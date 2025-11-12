<!DOCTYPE html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name','Laravel') }}</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    @stack('styles')
    <style>
        @keyframes floatMoon {
            0%,100% { transform: translateY(0) scale(1); opacity: 0.9; }
            50% { transform: translateY(-10px) scale(1.03); opacity: 1; }
        }
        @keyframes shimmer {
            0% { opacity: 0.15; }
            50% { opacity: 0.35; }
            100% { opacity: 0.15; }
        }
    </style>
</head>
<body class="relative min-h-screen overflow-hidden bg-slate-950 antialiased text-slate-100">
    <div class="pointer-events-none absolute inset-0 bg-[url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1800&q=80')] bg-cover bg-center brightness-[0.45]"></div>
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-sky-900/70 via-slate-900/60 to-slate-950/90"></div>
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_20%_20%,rgba(125,211,252,0.35),transparent_55%)]"></div>

    <div class="pointer-events-none absolute top-16 right-[12%] h-40 w-40 rounded-full bg-[radial-gradient(circle_at_center,_rgba(226,232,240,0.95),_rgba(56,189,248,0.75),_rgba(30,64,175,0.5))] shadow-[0_0_40px_rgba(59,130,246,0.55)] animate-[floatMoon_9s_ease-in-out_infinite]"></div>
    <div class="pointer-events-none absolute bottom-12 left-[18%] h-28 w-28 rounded-full bg-[radial-gradient(circle,_rgba(59,130,246,0.35),transparent_70%)] blur-2xl animate-[shimmer_14s_linear_infinite]"></div>

    <main class="relative z-10 flex min-h-screen items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
        <div class="w-full max-w-md sm:max-w-lg">
            {{ $slot }}
        </div>
    </main>
</body>
</html>
