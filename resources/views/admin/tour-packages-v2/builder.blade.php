@extends('admin.layouts.app')

@section('title', ($tour ? 'Edit Package V2 - ' . $tour->title : 'Create Package V2'))
@section('page-title', ($tour ? 'Edit Package V2' : 'Create Package V2'))

@section('content')
    @include('admin.tours.partials.form', [
        'action' => $tour?->exists ? route('admin.tour-packages-v2.update', $tour) : route('admin.tour-packages-v2.store'),
        'method' => $tour?->exists ? 'PUT' : 'POST',
        'tour' => $tour,
        'categories' => $categories,
        'destinations' => $destinations,
        'existingTranslations' => $existingTranslations ?? collect(),
    ])
@endsection
