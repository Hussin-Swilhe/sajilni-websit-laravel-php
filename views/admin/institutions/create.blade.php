@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10 px-6">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">Create Institution</h1>
        <p class="text-sm text-gray-500">Provide the details for a new institution profile.</p>
    </div>

    <form action="{{ route('admin.institutions.store') }}" method="POST" enctype="multipart/form-data" class="bg-white shadow rounded px-6 py-6 space-y-6">
        @include('admin.institutions._form', ['buttonText' => 'Create Institution'])
    </form>
</div>
@endsection
