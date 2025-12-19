<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'School Management System') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <!-- Animations -->
    <style>
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up { animation: fadeUp .8s ease-out forwards; }
        .delay-1 { animation-delay: .15s; }
        .delay-2 { animation-delay: .3s; }
        .delay-3 { animation-delay: .45s; }
    </style>
</head>

<body class="bg-gradient-to-br from-emerald-50 via-green-50 to-lime-50
             dark:bg-[#0a0a0a] text-emerald-900
             min-h-screen flex flex-col items-center justify-center p-6 lg:p-8">


<!-- Header -->
<header class="w-full lg:max-w-5xl flex justify-end mb-6 text-sm">
    @if (Route::has('login'))
        <nav class="flex gap-4">
            @auth
                <a href="{{ url('/dashboard') }}"
                   class="px-5 py-1.5 border rounded-md hover:bg-gray-100 dark:hover:bg-[#1f1f1f]">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="px-5 py-1.5 hover:underline">
                    Log in
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                       class="px-5 py-1.5 border rounded-md hover:bg-gray-100 dark:hover:bg-[#1f1f1f]">
                        Register
                    </a>
                @endif
            @endauth
        </nav>
    @endif
</header>

<!-- Main -->
<main class="w-full max-w-5xl grid lg:grid-cols-2 overflow-hidden rounded-xl shadow-xl">

    <!-- Left Content -->
    <section class="bg-white dark:bg-[#161615] p-8 lg:p-14 animate-fade-up">

        <h1 class="text-3xl lg:text-4xl font-bold mb-4 tracking-tight">
            All-in-One School Management Platform
        </h1>

        <p class="text-gray-600 dark:text-gray-400 mb-8 max-w-xl animate-fade-up delay-1">
            Manage students, staff, academics, grades, and schedules from one secure, modern dashboard.
        </p>

        <!-- Features -->
        <ul class="space-y-4 mb-10">
            <li class="group flex gap-4 p-4 rounded-lg hover:bg-blue-50 dark:hover:bg-[#1f1f1f]
                       transition animate-fade-up delay-1">
                <span class="text-blue-600 group-hover:scale-110 transition">🎓</span>
                <div>
                    <strong>Student Management</strong>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Enrollment, attendance & academic records
                    </p>
                </div>
            </li>

            <li class="group flex gap-4 p-4 rounded-lg hover:bg-green-50 dark:hover:bg-[#1f1f1f]
                       transition animate-fade-up delay-2">
                <span class="text-green-600 group-hover:scale-110 transition">👩‍🏫</span>
                <div>
                    <strong>Staff & Faculty</strong>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Manage teachers, admins & schedules
                    </p>
                </div>
            </li>

            <li class="group flex gap-4 p-4 rounded-lg hover:bg-purple-50 dark:hover:bg-[#1f1f1f]
                       transition animate-fade-up delay-2">
                <span class="text-purple-600 group-hover:scale-110 transition">📊</span>
                <div>
                    <strong>Grade Management</strong>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Report cards & performance tracking
                    </p>
                </div>
            </li>

            <li class="group flex gap-4 p-4 rounded-lg hover:bg-orange-50 dark:hover:bg-[#1f1f1f]
                       transition animate-fade-up delay-3">
                <span class="text-orange-600 group-hover:scale-110 transition">📅</span>
                <div>
                    <strong>Timetables & Scheduling</strong>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Classes, exams & school events
                    </p>
                </div>
            </li>
        </ul>

        <!-- CTA -->
        <div class="flex gap-4 flex-wrap animate-fade-up delay-3">
            @guest
                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-md
                          bg-gradient-to-r from-blue-600 to-indigo-600
                          text-white font-semibold shadow-lg
                          hover:from-blue-700 hover:to-indigo-700 transition">
                    Get Started →
                </a>

                <a href="#features"
                   class="px-6 py-3 border rounded-md hover:bg-gray-100 dark:hover:bg-[#1f1f1f] transition">
                    Learn More
                </a>
            @else
                <a href="{{ url('/dashboard') }}"
                   class="px-6 py-3 bg-black text-white rounded-md hover:bg-gray-800 transition">
                    Go to Dashboard
                </a>
            @endguest
        </div>
    </section>

    <!-- Right Visual -->
    <section class="relative bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700
                    text-white flex items-center justify-center p-10">

        <div class="absolute -top-24 -right-24 w-72 h-72 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-black/10 rounded-full blur-2xl"></div>

        <div class="relative text-center animate-fade-up">
            <div class="text-6xl mb-4">🏫</div>
            <h2 class="text-2xl font-bold mb-2">Welcome to Your School Portal</h2>
            <p class="text-blue-100">
                Empowering education through technology
            </p>
        </div>
    </section>

</main>

</body>
</html>
