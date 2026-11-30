@extends('admin.layouts.app')

@section('title', 'Create Guest Package')
@section('page-title', 'Create Guest Package')

@section('content')
    @include('admin.tour-packages.partials.form', [
        'action' => route('admin.tour-packages.store'),
        'method' => 'POST',
        'tourPackage' => null,
        'formData' => $formData,
        'tours' => $tours,
        'safaris' => $safaris,
        'accommodations' => $accommodations,
        'roomTypes' => $roomTypes,
        'translationLocales' => $translationLocales,
        'defaultLocale' => $defaultLocale,
        'selectedTourId' => $selectedTourId,
        'selectedSafariId' => $selectedSafariId,
    ])
@endsection
