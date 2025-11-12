@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">Institutions</h1>
        <a href="{{ route('admin.institutions.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded hover:bg-indigo-700">Create Institution</a>
    </div>

    @if (session('status'))
        <div class="mb-4 rounded bg-green-50 border border-green-200 text-green-700 px-4 py-3 text-sm">
            {{ session('status') }}
        </div>
    @endif

    <form method="GET" class="mb-6">
        <div class="flex gap-3">
            <input type="text" name="q" value="{{ $search }}" placeholder="Search by name, slug or city" class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" />
            <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm font-medium rounded hover:bg-gray-900">Search</button>
        </div>
    </form>

    <div class="bg-white shadow rounded overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Type</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Visibility</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($institutions as $institution)
                    <tr>
                        <td class="px-4 py-3 text-gray-600">{{ $institution->id }}</td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-900">{{ $institution->name }}</div>
                            <div class="text-xs text-gray-500">{{ $institution->slug }}</div>
                        </td>
                        <td class="px-4 py-3 capitalize text-gray-600">{{ $institution->type }}</td>
                        <td class="px-4 py-3 capitalize">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs {{ $institution->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($institution->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 capitalize text-gray-600">{{ $institution->visibility }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.institutions.edit', $institution) }}" class="text-indigo-600 hover:text-indigo-900 text-sm mr-3">Edit</a>
                            <form action="{{ route('admin.institutions.destroy', $institution) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm" onclick="return confirm('Delete this institution?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">No institutions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $institutions->links() }}
    </div>
</div>
@endsection
