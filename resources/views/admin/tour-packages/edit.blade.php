@extends('admin.layouts.app')

@section('title', 'Edit Guest Package')
@section('page-title', 'Edit Guest Package')

@section('content')
    @include('admin.tour-packages.partials.form', [
        'action' => route('admin.tour-packages.update', $tourPackage),
        'method' => 'PUT',
        'tourPackage' => $tourPackage,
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
