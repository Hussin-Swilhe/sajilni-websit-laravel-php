@php($isEdit = isset($institution) && $institution->exists)

@csrf

<div class="space-y-6">
    <div>
        <label class="block text-sm font-medium text-gray-700">Name</label>
        <input type="text" name="name" value="{{ old('name', $institution->name ?? '') }}" class="mt-1 block w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>
        @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Type</label>
            <select name="type" class="mt-1 block w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>
                <option value="university" @selected(old('type', $institution->type ?? '') === 'university')>University</option>
                <option value="school" @selected(old('type', $institution->type ?? '') === 'school')>School</option>
            </select>
            @error('type')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Slug</label>
            <input type="text" name="slug" value="{{ old('slug', $institution->slug ?? '') }}" class="mt-1 block w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            <p class="mt-1 text-xs text-gray-500">Leave blank to auto-generate.</p>
            @error('slug')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" class="mt-1 block w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>
                @foreach (['draft','published','archived'] as $status)
                    <option value="{{ $status }}" @selected(old('status', $institution->status ?? 'draft') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            @error('status')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Visibility</label>
        <select name="visibility" class="mt-1 block w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>
            @foreach (['public','private'] as $visibility)
                <option value="{{ $visibility }}" @selected(old('visibility', $institution->visibility ?? 'public') === $visibility)>{{ ucfirst($visibility) }}</option>
            @endforeach
        </select>
        @error('visibility')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Description</label>
        <textarea name="description" rows="4" class="mt-1 block w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $institution->description ?? '') }}</textarea>
        @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Contact Email</label>
            <input type="email" name="contact_email" value="{{ old('contact_email', $institution->contact_email ?? '') }}" class="mt-1 block w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            @error('contact_email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Contact Phone</label>
            <input type="text" name="contact_phone" value="{{ old('contact_phone', $institution->contact_phone ?? '') }}" class="mt-1 block w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            @error('contact_phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Website URL</label>
        <input type="url" name="website_url" value="{{ old('website_url', $institution->website_url ?? '') }}" class="mt-1 block w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
        @error('website_url')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Address</label>
            <input type="text" name="address" value="{{ old('address', $institution->address ?? '') }}" class="mt-1 block w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            @error('address')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">City</label>
            <input type="text" name="city" value="{{ old('city', $institution->city ?? '') }}" class="mt-1 block w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            @error('city')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Country</label>
            <input type="text" name="country" value="{{ old('country', $institution->country ?? '') }}" class="mt-1 block w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            @error('country')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Latitude</label>
            <input type="text" name="location_lat" value="{{ old('location_lat', $institution->location_lat ?? '') }}" class="mt-1 block w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            @error('location_lat')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Longitude</label>
            <input type="text" name="location_lng" value="{{ old('location_lng', $institution->location_lng ?? '') }}" class="mt-1 block w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            @error('location_lng')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Logo</label>
            <input type="file" name="logo" accept="image/*" class="mt-1 block w-full text-sm text-gray-700">
            @error('logo')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Cover Image</label>
            <input type="file" name="cover" accept="image/*" class="mt-1 block w-full text-sm text-gray-700">
            @error('cover')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Facebook</label>
            <input type="url" name="socials[facebook]" value="{{ old('socials.facebook', $institution->socials['facebook'] ?? '') }}" class="mt-1 block w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Twitter / X</label>
            <input type="url" name="socials[twitter]" value="{{ old('socials.twitter', $institution->socials['twitter'] ?? '') }}" class="mt-1 block w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Instagram</label>
            <input type="url" name="socials[instagram]" value="{{ old('socials.instagram', $institution->socials['instagram'] ?? '') }}" class="mt-1 block w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">YouTube</label>
            <input type="url" name="socials[youtube]" value="{{ old('socials.youtube', $institution->socials['youtube'] ?? '') }}" class="mt-1 block w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700">LinkedIn</label>
            <input type="url" name="socials[linkedin]" value="{{ old('socials.linkedin', $institution->socials['linkedin'] ?? '') }}" class="mt-1 block w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
        </div>
    </div>

    <div class="pt-4">
        <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded hover:bg-indigo-700">
            {{ $buttonText ?? ($isEdit ? 'Update Institution' : 'Create Institution') }}
        </button>
    </div>
</div>
