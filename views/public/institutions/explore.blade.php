@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-10 px-6 space-y-8">
    <div class="text-center space-y-2">
        <h1 class="text-3xl font-bold text-gray-900">Explore Institutions</h1>
        <p class="text-sm text-gray-500">Discover universities and schools available to the public.</p>
    </div>

    <form method="GET" class="max-w-3xl mx-auto">
        <div class="flex gap-3">
            <input type="text" name="q" value="{{ $search }}" placeholder="Search by name, city or country" class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded hover:bg-indigo-700">Search</button>
        </div>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($institutions as $institution)
            <div class="bg-white shadow rounded overflow-hidden flex flex-col">
                <div class="h-40 w-full bg-gray-100 flex items-center justify-center">
                    @if ($institution->logo_path)
                        <img src="{{ asset($institution->logo_path) }}" alt="{{ $institution->name }} logo" class="h-24 object-contain">
                    @else
                        <span class="text-3xl font-semibold text-gray-400">{{ strtoupper(substr($institution->name, 0, 1)) }}</span>
                    @endif
                </div>
                <div class="p-4 flex-1 flex flex-col">
                    <h2 class="text-lg font-semibold text-gray-900">{{ $institution->name }}</h2>
                    <p class="text-sm text-gray-500 mb-2">{{ ucfirst($institution->type) }} • {{ $institution->city }}, {{ $institution->country }}</p>
                    <a href="{{ route('institutions.public.show', $institution->slug) }}" class="mt-auto inline-flex items-center text-sm text-indigo-600 hover:text-indigo-800">View Profile</a>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center text-gray-500">No institutions match your search.</div>
        @endforelse
    </div>

    <div>
        {{ $institutions->links() }}
    </div>
</div>
@endsection

