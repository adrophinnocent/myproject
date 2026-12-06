@props([
    'what' => null,
    'why' => null,
    'guidelines' => null,
    'example' => null,
    'mistakes' => null,
    'targetId' => null,
    'model' => null,
    'minCount' => null,
    'maxCount' => null,
    'countType' => 'chars', // 'chars' or 'words'
    'theme' => 'dark',     // 'dark' or 'light'
    'initOpen' => false,
])

@php
    $isDark = $theme === 'dark';
    $wrapperBg = $isDark ? 'bg-[#08221a]/90 border-emerald-500/20 text-slate-200' : 'bg-emerald-50/80 border-emerald-200 text-slate-800';
    $headerText = $isDark ? 'text-emerald-300' : 'text-emerald-900';
    $badgeBg = $isDark ? 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30' : 'bg-emerald-100 text-emerald-800 border-emerald-300';
    $subHeadText = $isDark ? 'text-amber-300' : 'text-amber-800';
    $mutedText = $isDark ? 'text-slate-400' : 'text-slate-600';
    $exampleBg = $isDark ? 'bg-[#05140f] border-emerald-500/20 text-slate-300 font-mono text-[11px]' : 'bg-white border-emerald-200 text-slate-700 font-mono text-[11px]';
    $mistakeBg = $isDark ? 'bg-rose-950/40 border-rose-500/20 text-rose-200' : 'bg-rose-50 border-rose-200 text-rose-800';
@endphp

<div x-data="{
        open: @js((bool)$initOpen),
        count: 0,
        wordCount: 0,
        status: 'draft', // 'draft', 'optimal', 'warning'
        targetEl: null,

        updateCounts(val) {
            val = val || '';
            this.count = val.length;
            const trimmed = val.trim();
            this.wordCount = trimmed ? trimmed.split(/\s+/).filter(Boolean).length : 0;

            const current = this.countType === 'words' ? this.wordCount : this.count;
            const min = @js($minCount ?? 0);
            const max = @js($maxCount ?? 0);

            if (min > 0 && max > 0) {
                if (current >= min && current <= max) {
                    this.status = 'optimal';
                } else if (current > 0 && Math.abs(current - min) <= Math.max(10, min * 0.25)) {
                    this.status = 'warning';
                } else if (current > max) {
                    this.status = 'warning';
                } else {
                    this.status = 'draft';
                }
            } else if (min > 0) {
                this.status = current >= min ? 'optimal' : 'draft';
            } else if (max > 0) {
                this.status = current <= max ? 'optimal' : 'warning';
            } else {
                this.status = 'draft';
            }
        },

        init() {
            this.$nextTick(() => {
                const id = @js($targetId);
                if (id) {
                    this.targetEl = document.getElementById(id);
                    if (this.targetEl) {
                        this.updateCounts(this.targetEl.value);
                        this.targetEl.addEventListener('input', (e) => this.updateCounts(e.target.value));
                        this.targetEl.addEventListener('change', (e) => this.updateCounts(e.target.value));
                    }
                }
            });
        }
    }"
    class="rounded-xl border p-3.5 mt-2 transition-all {{ $wrapperBg }}">

    <!-- Header / Toggle Line -->
    <div class="flex items-center justify-between gap-3 cursor-pointer select-none" @click="open = !open">
        <div class="flex items-center gap-2 min-w-0">
            <span class="inline-flex items-center justify-center w-6 h-6 rounded-lg text-xs font-bold {{ $badgeBg }}">
                💡
            </span>
            <span class="text-xs font-bold uppercase tracking-wider {{ $headerText }}">
                Content Guidance & Editorial Instructions
            </span>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <!-- Live Counter Pill (If target targetId or min/max set) -->
            @if($targetId || $minCount || $maxCount)
                <template x-if="targetEl || @js((bool)$targetId)">
                    <div class="flex items-center gap-1.5 text-[11px] font-mono font-medium">
                        <span x-text="countType === 'words' ? wordCount + ' words' : count + ' chars'"></span>
                        @if($minCount || $maxCount)
                            <span class="opacity-60">
                                (Target: {{ $minCount ? $minCount : '0' }}{{ $maxCount ? '–'.$maxCount : '+' }} {{ $countType }})
                            </span>
                            <span x-show="status === 'optimal'" class="px-1.5 py-0.5 rounded text-[10px] font-sans font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                                ✓ Optimal Length
                            </span>
                            <span x-show="status === 'warning'" class="px-1.5 py-0.5 rounded text-[10px] font-sans font-bold bg-amber-500/20 text-amber-300 border border-amber-400/30">
                                ⚠️ Recommendation Adjustment
                            </span>
                        @endif
                    </div>
                </template>
            @endif

            <button type="button" class="text-xs font-semibold hover:underline flex items-center gap-1 opacity-80">
                <span x-text="open ? 'Hide Tips ▲' : 'View Tips ▼'"></span>
            </button>
        </div>
    </div>

    <!-- Expanded Details Section -->
    <div x-show="open" x-cloak class="mt-3.5 pt-3.5 border-t border-current/10 space-y-3 text-xs leading-relaxed">
        @if($what)
            <div>
                <p class="font-bold uppercase tracking-wider text-[10px] {{ $subHeadText }}">A. What should you write?</p>
                <p class="mt-0.5 {{ $mutedText }}">{{ $what }}</p>
            </div>
        @endif

        @if($why)
            <div>
                <p class="font-bold uppercase tracking-wider text-[10px] {{ $subHeadText }}">B. Why is this important?</p>
                <p class="mt-0.5 {{ $mutedText }}">{{ $why }}</p>
            </div>
        @endif

        @if($guidelines)
            <div>
                <p class="font-bold uppercase tracking-wider text-[10px] {{ $subHeadText }}">C. Writing guidelines & recommended length</p>
                <div class="mt-0.5 {{ $mutedText }} whitespace-pre-line">{{ $guidelines }}</div>
            </div>
        @endif

        @if($example)
            <div>
                <p class="font-bold uppercase tracking-wider text-[10px] {{ $subHeadText }}">D. Realistic Example</p>
                <div class="mt-1 p-2.5 rounded-lg border {{ $exampleBg }}">
                    {{ $example }}
                </div>
            </div>
        @endif

        @if($mistakes)
            <div>
                <p class="font-bold uppercase tracking-wider text-[10px] text-rose-400">E. Common mistakes to avoid</p>
                <div class="mt-1 p-2.5 rounded-lg border {{ $mistakeBg }}">
                    {{ $mistakes }}
                </div>
            </div>
        @endif
    </div>
</div>
