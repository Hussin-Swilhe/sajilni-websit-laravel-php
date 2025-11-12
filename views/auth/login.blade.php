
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

            <form method="POST" action="{{ route('login') }}" class="login__form">
                @csrf

                <h1 class="login__title">Login</h1>

                @if ($errors->any())
                    <div class="mb-4" style="background:#fee2e2;border:1px solid #fecaca;color:#991b1b;border-radius:12px;padding:10px;">
                        <ul style="margin-left:18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="login__inputs">
                    <!-- Email -->
                    <div class="login__box">
                        <input type="email" placeholder="Email" name="email" value="{{ old('email') }}" required autofocus class="login__input">
                        <i class="ri-mail-line"></i>
                    </div>

                    <!-- Password -->
                    <div class="login__box">
                        <input type="password" placeholder="Password" id="login-pass" name="password" required autocomplete="current-password" class="login__input">
                        <i class="ri-eye-off-line login__eye" id="login-eye"></i>
                    </div>
                </div>

                <div class="login__check">
                    <input type="checkbox" class="login__check-input" id="remember_me" name="remember">
                    <label for="remember_me" class="login__check-label">Remember me</label>
                </div>

                <button type="submit" class="login__button">Login</button>

                <div class="login__register">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Forgot your password?</a>
                    @endif
                </div>
                <div class="login__register">
                    <span>Don't have an account?</span>
                    <a href="{{ route('register') }}"> Register</a>
                </div>
            </form>
    </div>
</body>
</html>
