<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiVisibilityCheck;
use App\Models\SearchAnswer;
use App\Models\SearchContentAssignment;
use App\Models\SearchQuestion;
use App\Models\SearchQuestionCategory;
use App\Models\Tour;
use App\Services\AIGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class AiSearchIntelligenceController extends Controller
{
    protected function assertTablesExist(): void
    {
        $tables = [
            'search_question_categories',
            'search_questions',
            'search_answers',
            'search_content_assignments',
            'ai_visibility_checks',
        ];
        $missing = array_values(array_filter($tables, fn ($table) => ! Schema::hasTable($table)));

        if ($missing !== []) {
            Log::error('AI search request blocked because database tables are missing.', ['tables' => $missing]);
            abort(503, 'AI search management is unavailable because the database schema is incomplete.');
        }
    }

    public function dashboard()
    {
        $this->assertTablesExist();

        $totalQuestions = SearchQuestion::count();
        $draftCount = SearchQuestion::where('status', 'draft')->count();
        $approvedCount = SearchQuestion::where('status', 'approved')->count();
        $publishedCount = SearchQuestion::where('status', 'published')->count();
        $archivedCount = SearchQuestion::where('status', 'archived')->count();

        $categories = SearchQuestionCategory::withCount('questions')->orderBy('sort_order')->get();

        $visibilityStats = AiVisibilityCheck::selectRaw('
            COUNT(*) as total_checks,
            SUM(CASE WHEN is_brand_mentioned = 1 THEN 1 ELSE 0 END) as brand_mentions,
            SUM(CASE WHEN is_source_cited = 1 THEN 1 ELSE 0 END) as source_cites
        ')->first();

        $mentionRate = ($visibilityStats && $visibilityStats->total_checks > 0)
            ? round(($visibilityStats->brand_mentions / $visibilityStats->total_checks) * 100, 1)
            : 0;

        $recentQuestions = SearchQuestion::with(['category', 'tour', 'answer'])
            ->latest()
            ->take(8)
            ->get();

        $recentVisibilityChecks = AiVisibilityCheck::latest('check_date')
            ->take(5)
            ->get();

        return view('admin.ai-search.dashboard', compact(
            'totalQuestions',
            'draftCount',
            'approvedCount',
            'publishedCount',
            'archivedCount',
            'categories',
            'visibilityStats',
            'mentionRate',
            'recentQuestions',
            'recentVisibilityChecks'
        ));
    }

    public function questionsIndex(Request $request)
    {
        $this->assertTablesExist();

        $query = SearchQuestion::with(['category', 'tour', 'answer', 'assignments']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('question', 'like', "%{$search}%")
                    ->orWhere('primary_keyword', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search_intent')) {
            $query->where('search_intent', $request->search_intent);
        }

        if ($request->filled('target_country')) {
            $query->where('target_country', $request->target_country);
        }

        $questions = $query->latest()->paginate(15)->withQueryString();
        $categories = SearchQuestionCategory::where('is_active', true)->orderBy('name')->get();
        $tours = Tour::published()->orderBy('title')->get(['id', 'title']);

        return view('admin.ai-search.questions.index', compact('questions', 'categories', 'tours'));
    }

    public function createQuestion()
    {
        $this->assertTablesExist();

        $categories = SearchQuestionCategory::where('is_active', true)->orderBy('name')->get();
        $tours = Tour::published()->orderBy('title')->get(['id', 'title']);

        return view('admin.ai-search.questions.create', compact('categories', 'tours'));
    }

    public function storeQuestion(Request $request)
    {
        $this->assertTablesExist();

        $validated = $request->validate([
            'category_id' => 'required|exists:search_question_categories,id',
            'tour_id' => 'nullable|exists:tours,id',
            'question' => 'required|string|max:1000',
            'primary_keyword' => 'nullable|string|max:255',
            'secondary_keywords' => 'nullable|array',
            'search_intent' => 'required|string|in:informational,commercial,transactional,navigational',
            'target_country' => 'nullable|string|max:100',
            'suggested_content_type' => 'required|string|in:tour,destination,blog,faq,company',
            'status' => 'required|string|in:draft,approved,published,archived',
            'answer_title' => 'nullable|string|max:255',
            'answer_content' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'related_questions' => 'nullable|array',
        ]);

        $validated['created_by'] = auth()->id();
        $question = SearchQuestion::create($validated);

        if (! empty($validated['answer_content'])) {
            $answer = SearchAnswer::create([
                'search_question_id' => $question->id,
                'title' => $validated['answer_title'] ?? $question->question,
                'content' => $validated['answer_content'],
                'meta_description' => $validated['meta_description'] ?? null,
                'related_questions' => $validated['related_questions'] ?? [],
                'is_approved' => in_array($validated['status'], ['approved', 'published']),
                'approved_by' => in_array($validated['status'], ['approved', 'published']) ? auth()->id() : null,
                'approved_at' => in_array($validated['status'], ['approved', 'published']) ? now() : null,
            ]);

            if ($validated['status'] === 'published') {
                SearchContentAssignment::create([
                    'search_question_id' => $question->id,
                    'target_type' => $validated['suggested_content_type'],
                    'target_id' => $question->tour_id,
                    'is_published' => true,
                    'published_at' => now(),
                ]);
            }
        }

        return redirect()->route('admin.ai-search.questions.index')->with('success', 'Search Question & Answer created successfully!');
    }

    public function editQuestion(SearchQuestion $question)
    {
        $this->assertTablesExist();

        $question->load(['category', 'tour', 'answer', 'assignments']);
        $categories = SearchQuestionCategory::where('is_active', true)->orderBy('name')->get();
        $tours = Tour::published()->orderBy('title')->get(['id', 'title']);

        return view('admin.ai-search.questions.edit', compact('question', 'categories', 'tours'));
    }

    public function updateQuestion(Request $request, SearchQuestion $question)
    {
        $this->assertTablesExist();

        $validated = $request->validate([
            'category_id' => 'required|exists:search_question_categories,id',
            'tour_id' => 'nullable|exists:tours,id',
            'question' => 'required|string|max:1000',
            'primary_keyword' => 'nullable|string|max:255',
            'secondary_keywords' => 'nullable|array',
            'search_intent' => 'required|string|in:informational,commercial,transactional,navigational',
            'target_country' => 'nullable|string|max:100',
            'suggested_content_type' => 'required|string|in:tour,destination,blog,faq,company',
            'status' => 'required|string|in:draft,approved,published,archived',
            'answer_title' => 'nullable|string|max:255',
            'answer_content' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'related_questions' => 'nullable|array',
            'target_id' => 'nullable|integer',
        ]);

        $question->update($validated);

        if (! empty($validated['answer_content'])) {
            $isApproved = in_array($validated['status'], ['approved', 'published']);

            $question->answer()->updateOrCreate(
                ['search_question_id' => $question->id],
                [
                    'title' => $validated['answer_title'] ?? $question->question,
                    'content' => $validated['answer_content'],
                    'meta_description' => $validated['meta_description'] ?? null,
                    'related_questions' => $validated['related_questions'] ?? [],
                    'is_approved' => $isApproved,
                    'approved_by' => $isApproved ? auth()->id() : null,
                    'approved_at' => $isApproved ? now() : null,
                ]
            );

            if ($validated['status'] === 'published') {
                SearchContentAssignment::updateOrCreate(
                    ['search_question_id' => $question->id],
                    [
                        'target_type' => $validated['suggested_content_type'],
                        'target_id' => $validated['target_id'] ?? $question->tour_id,
                        'is_published' => true,
                        'published_at' => now(),
                    ]
                );
            }
        }

        return redirect()->route('admin.ai-search.questions.index')->with('success', 'Search Question & Answer updated successfully!');
    }

    public function destroyQuestion(SearchQuestion $question)
    {
        $question->delete();

        return redirect()->route('admin.ai-search.questions.index')->with('success', 'Search Question deleted.');
    }

    public function generateAiAnswer(Request $request, AIGenerator $aiGenerator)
    {
        $request->validate([
            'question' => 'required|string',
            'category_id' => 'nullable|exists:search_question_categories,id',
            'tour_id' => 'nullable|exists:tours,id',
        ]);

        $categoryName = 'Tanzania Safari';
        if ($request->filled('category_id')) {
            $cat = SearchQuestionCategory::find($request->category_id);
            if ($cat) {
                $categoryName = $cat->name;
            }
        }

        $tourTitle = null;
        if ($request->filled('tour_id')) {
            $tour = Tour::find($request->tour_id);
            if ($tour) {
                $tourTitle = $tour->title;
            }
        }

        $aiResult = $aiGenerator->generateSearchAnswerAndSeo($request->question, $categoryName, $tourTitle);

        return response()->json([
            'success' => true,
            'data' => $aiResult,
        ]);
    }

    public function visibilityIndex(Request $request)
    {
        $this->assertTablesExist();

        $query = AiVisibilityCheck::query();

        if ($request->filled('platform')) {
            $query->where('ai_platform', $request->platform);
        }

        if ($request->filled('search')) {
            $query->where('query_text', 'like', "%{$request->search}%");
        }

        $checks = $query->latest('check_date')->paginate(15)->withQueryString();

        $stats = [
            'total' => AiVisibilityCheck::count(),
            'chatgpt' => AiVisibilityCheck::where('ai_platform', 'ChatGPT')->count(),
            'gemini' => AiVisibilityCheck::where('ai_platform', 'Gemini')->count(),
            'perplexity' => AiVisibilityCheck::where('ai_platform', 'Perplexity')->count(),
            'mentioned_count' => AiVisibilityCheck::where('is_brand_mentioned', true)->count(),
            'cited_count' => AiVisibilityCheck::where('is_source_cited', true)->count(),
        ];

        return view('admin.ai-search.visibility.index', compact('checks', 'stats'));
    }

    public function storeVisibilityCheck(Request $request)
    {
        $this->assertTablesExist();

        $validated = $request->validate([
            'query_text' => 'required|string|max:1000',
            'ai_platform' => 'required|string|in:ChatGPT,Gemini,Perplexity,Copilot,Claude,Other',
            'is_brand_mentioned' => 'nullable|boolean',
            'is_source_cited' => 'nullable|boolean',
            'competitors_mentioned' => 'nullable|array',
            'source_link' => 'nullable|url',
            'check_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $validated['is_brand_mentioned'] = $request->has('is_brand_mentioned');
        $validated['is_source_cited'] = $request->has('is_source_cited');
        $validated['created_by'] = auth()->id();

        AiVisibilityCheck::create($validated);

        return redirect()->route('admin.ai-search.visibility.index')->with('success', 'AI Visibility Test recorded successfully!');
    }

    public function destroyVisibilityCheck(AiVisibilityCheck $check)
    {
        $check->delete();

        return redirect()->route('admin.ai-search.visibility.index')->with('success', 'Visibility record removed.');
    }
}
