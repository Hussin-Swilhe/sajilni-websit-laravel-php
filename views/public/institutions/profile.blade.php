@extends('layouts.app')

@section('content')
<div class="bg-gray-100">
    <div class="relative">
        @if ($institution->cover_path)
            <img src="{{ asset($institution->cover_path) }}" alt="{{ $institution->name }} cover" class="h-56 w-full object-cover">
        @else
            <div class="h-56 w-full bg-gradient-to-r from-indigo-500 to-purple-600"></div>
        @endif
        <div class="absolute -bottom-16 left-1/2 transform -translate-x-1/2">
            <div class="h-32 w-32 rounded-full border-4 border-white overflow-hidden bg-white shadow-lg">
                @if ($institution->logo_path)
                    <img src="{{ asset($institution->logo_path) }}" alt="{{ $institution->name }} logo" class="h-full w-full object-cover">
                @else
                    <div class="h-full w-full flex items-center justify-center text-3xl font-semibold text-gray-500">{{ Str::upper(Str::substr($institution->name, 0, 1)) }}</div>
                @endif
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto pt-20 pb-10 px-6 space-y-8">
        <div class="text-center">
            <h1 class="text-3xl font-bold text-gray-900">{{ $institution->name }}</h1>
            <p class="mt-2 text-sm text-gray-500 uppercase tracking-wide">{{ ucfirst($institution->type) }}</p>
            <p class="mt-1 text-sm text-gray-600">{{ $institution->city }}, {{ $institution->country }}</p>
        </div>

        <div class="flex flex-wrap justify-center gap-3 text-sm">
            @if ($institution->website_url)
                <a href="{{ $institution->website_url }}" target="_blank" rel="noopener" class="px-3 py-1 bg-indigo-600 text-white rounded-full">Website</a>
            @endif
            @foreach (['facebook' => 'Facebook', 'twitter' => 'Twitter', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'linkedin' => 'LinkedIn'] as $key => $label)
                @if (!empty($institution->socials[$key]))
                    <a href="{{ $institution->socials[$key] }}" target="_blank" rel="noopener" class="px-3 py-1 bg-gray-200 text-gray-700 rounded-full">{{ $label }}</a>
                @endif
            @endforeach
        </div>

        <div class="bg-white rounded shadow px-6 py-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-3">About</h2>
            <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $institution->description ?? 'No description provided yet.' }}</p>
            @if ($institution->address)
                <div class="mt-4 text-sm text-gray-600">
                    <span class="font-medium text-gray-800">Address:</span> {{ $institution->address }}
                </div>
            @endif
            @if ($institution->contact_email || $institution->contact_phone)
                <div class="mt-2 text-sm text-gray-600 space-y-1">
                    @if ($institution->contact_email)
                        <div><span class="font-medium text-gray-800">Email:</span> <a href="mailto:{{ $institution->contact_email }}" class="text-indigo-600">{{ $institution->contact_email }}</a></div>
                    @endif
                    @if ($institution->contact_phone)
                        <div><span class="font-medium text-gray-800">Phone:</span> {{ $institution->contact_phone }}</div>
                    @endif
                </div>
            @endif
        </div>

        @if ($institution->media->isNotEmpty())
            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Gallery</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach ($institution->media as $item)
                        <div class="rounded overflow-hidden shadow-sm">
                            <img src="{{ asset($item->path) }}" alt="{{ $item->caption }}" class="w-full h-48 object-cover">
                            @if ($item->caption)
                                <div class="px-3 py-2 text-sm text-gray-600">{{ $item->caption }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

