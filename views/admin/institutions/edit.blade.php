@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-10 px-6 space-y-10">
    <div>
        <h1 class="text-2xl font-semibold text-gray-900">Edit Institution</h1>
        <p class="text-sm text-gray-500">Update institution details, branding and gallery assets.</p>
    </div>

    @if (session('status'))
        <div class="rounded bg-green-50 border border-green-200 text-green-700 px-4 py-3 text-sm">
            {{ session('status') }}
        </div>
    @endif

    <div class="bg-white shadow rounded px-6 py-6">
        <form action="{{ route('admin.institutions.update', $institution) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @method('PUT')
            @include('admin.institutions._form', ['buttonText' => 'Update Institution'])
        </form>

        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h2 class="text-sm font-semibold text-gray-700 mb-2">Current Logo</h2>
                @if ($institution->logo_path)
                    <img src="{{ asset($institution->logo_path) }}" alt="{{ $institution->name }} logo" class="h-32 w-32 object-cover rounded border" />
                @else
                    <p class="text-sm text-gray-500">No logo uploaded yet.</p>
                @endif
            </div>
            <div>
                <h2 class="text-sm font-semibold text-gray-700 mb-2">Current Cover</h2>
                @if ($institution->cover_path)
                    <img src="{{ asset($institution->cover_path) }}" alt="{{ $institution->name }} cover" class="h-40 w-full object-cover rounded border" />
                @else
                    <p class="text-sm text-gray-500">No cover uploaded yet.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="bg-white shadow rounded px-6 py-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Gallery</h2>

        <form action="{{ route('admin.institutions.media.store', $institution) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            @csrf
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Image</label>
                <input type="file" name="file" accept="image/*" class="mt-1 block w-full text-sm text-gray-700" required>
                @error('file')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Caption</label>
                <input type="text" name="caption" value="{{ old('caption') }}" class="mt-1 block w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                @error('caption')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="flex items-end space-x-3">
                <label class="inline-flex items-center text-sm text-gray-700">
                    <input type="checkbox" name="is_featured" value="1" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <span class="ml-2">Featured</span>
                </label>
                <button type="submit" class="ml-auto inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded hover:bg-indigo-700">Add Media</button>
            </div>
        </form>

        @if ($media->isEmpty())
            <p class="text-sm text-gray-500">No gallery media yet.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                @foreach ($media as $item)
                    <div class="border rounded overflow-hidden">
                        <img src="{{ asset($item->path) }}" alt="{{ $item->caption }}" class="w-full h-40 object-cover">
                        <div class="p-3 space-y-2">
                            <div class="flex items-center justify-between text-sm text-gray-600">
                                <span>#{{ $item->sort_order }}</span>
                                @if ($item->is_featured)
                                    <span class="px-2 py-0.5 text-xs bg-yellow-100 text-yellow-800 rounded-full">Featured</span>
                                @endif
                            </div>
                            <p class="text-sm text-gray-800">{{ $item->caption ?? 'No caption' }}</p>
                            <form action="{{ route('admin.institutions.media.destroy', [$institution, $item]) }}" method="POST" onsubmit="return confirm('Remove this media item?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full text-center text-sm text-red-600 hover:text-red-800">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
