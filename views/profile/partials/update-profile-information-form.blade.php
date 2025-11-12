<section>
    <div class="bg-white rounded-2xl shadow-md p-8 max-w-lg mx-auto mt-10 space-y-6">
        <header class="space-y-2">
            <h2 class="text-xl font-bold text-gray-800 border-b border-gray-200 pb-2">
                {{ __('Profile Information') }}
            </h2>

            <p class="mt-2 text-sm text-gray-500">
                {{ __('Update your account\'s profile information and email address.') }}
            </p>
        </header>

        <form id="send-verification" method="post" action="{{ route('verification.send') }}" class="hidden">
            @csrf
        </form>

        <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
            @csrf
            @method('patch')

            <div class="space-y-2">
                <x-input-label for="name" :value="__('Name')" class="text-sm font-medium text-gray-700" />
                <x-text-input id="name" name="name" type="text"
                    class="w-full rounded-lg border border-gray-300 focus:border-sky-400 focus:ring focus:ring-sky-200 focus:ring-opacity-50 p-2.5"
                    :value="old('name', $user->name)" required autofocus autocomplete="name" />
                <x-input-error class="text-red-500 text-xs mt-1" :messages="$errors->get('name')" />
            </div>

            <div class="space-y-2">
                <x-input-label for="email" :value="__('Email')" class="text-sm font-medium text-gray-700" />
                <x-text-input id="email" name="email" type="email"
                    class="w-full rounded-lg border border-gray-300 focus:border-sky-400 focus:ring focus:ring-sky-200 focus:ring-opacity-50 p-2.5"
                    :value="old('email', $user->email)" required autocomplete="username" />
                <x-input-error class="text-red-500 text-xs mt-1" :messages="$errors->get('email')" />
            </div>

            <div class="space-y-2">
                <x-input-label for="phone" :value="__('رقم الهاتف')" class="text-sm font-medium text-gray-700" />
                <x-text-input id="phone" name="phone" type="text"
                    class="w-full rounded-lg border border-gray-300 focus:border-sky-400 focus:ring focus:ring-sky-200 focus:ring-opacity-50 p-2.5"
                    :value="old('phone', $user->phone)" autocomplete="tel" />
                <x-input-error class="text-red-500 text-xs mt-1" :messages="$errors->get('phone')" />
            </div>

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="space-y-2 text-sm text-gray-600">
                    <p>
                        {{ __('Your email address is unverified.') }}
                        <button form="send-verification"
                            class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-400 transition">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="font-medium text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif

            <div class="flex items-center">
                <button type="submit"
                    class="bg-gradient-to-r from-sky-400 to-blue-500 text-white font-semibold px-6 py-2.5 rounded-lg shadow hover:from-sky-500 hover:to-blue-600 transition">
                    {{ __('Save') }}
                </button>

                @if (session('status') === 'profile-updated')
                    <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                        class="text-green-600 text-sm ml-3">
                        {{ __('Saved.') }}
                    </p>
                @endif
            </div>
        </form>
    </div>
</section>
