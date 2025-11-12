<!DOCTYPE html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name','Laravel') }} — Login</title>

    <!-- Remix Icons (for eye/user/mail/lock icons) -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('bedim/styles.css') }}">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
     <img src="{{ asset('bedim/lo.png') }}" alt="image" class="login__bg ">

    <div class="login">
    <img src="{{ asset('bedim/login-bg.png') }}" alt="image" class="login__bg ">

        <form method="POST" action="{{ route('password.email') }}" class="login__form">
            @csrf

            <h1 class="login__title">Forgot Password</h1>

            <div class="mb-4 text-sm text-gray-600" style="text-align:center;">
                {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
            </div>

            @if (session('status'))
                <div class="mb-4" style="background:#d1fae5;border:1px solid #6ee7b7;color:#065f46;border-radius:12px;padding:10px;text-align:center;">
                    {{ session('status') }}
                </div>
            @endif

            <div class="login__inputs">
                <div class="login__box">
                    <input type="email" placeholder="Email" name="email" value="{{ old('email') }}" required autofocus class="login__input">
                    <i class="ri-mail-line"></i>
                </div>
            </div>

            <button type="submit" class="login__button">Email Password Reset Link</button>

            <div class="login__register">
                <a href="{{ route('login') }}">Back to Login</a>
            </div>
        </form>
    </div>
</body>
</html>
