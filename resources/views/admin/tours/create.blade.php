@extends('admin.layouts.app')

@section('title', 'Create Tour')
@section('page-title', 'Create Tour')

@section('content')
    @include('admin.tours.partials.form', [
        'action' => route('admin.tours.store'),
        'method' => 'POST',
        'tour' => null,
        'categories' => $categories,
        'destinations' => $destinations,
    ])
@endsection