@extends('admin.layouts.app')

@section('title', 'Edit Tour')
@section('page-title', 'Edit Tour')

@section('content')
    @include('admin.tours.partials.form', [
        'action' => route('admin.tours.update', $tour),
        'method' => 'PUT',
        'tour' => $tour,
        'categories' => $categories,
        'destinations' => $destinations,
    ])
@endsection