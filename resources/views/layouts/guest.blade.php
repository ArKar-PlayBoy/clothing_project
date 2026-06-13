<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>CHROME // AUTHENTICATION</title>

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;700;900&display=swap" rel="stylesheet">

        <!-- Prevent flash of wrong theme -->
        <script>
            if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        </script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-white font-sans antialiased min-h-screen flex flex-col items-center justify-center p-6">
        
<!-- Dark Mode Toggle -->
<button
@click="$store.darkMode.toggle()"
class="absolute top-6 right-6 p-2 rounded-md text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 focus:outline-none transition-colors"
aria-label="Toggle dark mode"
>
<template x-if="$store.darkMode.dark">
<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
</svg>
</template>
<template x-if="!$store.darkMode.dark">
<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
</svg>
</template>
</button>

        <div class="w-full max-w-md">
            <!-- Absolute Logo -->
            <div class="text-center mb-20">
                <a href="/" class="font-display text-6xl text-gray-900 dark:text-white tracking-tighter hover:opacity-50 transition-opacity uppercase">
                    CHROME
                </a>
                <div class="w-20 h-1 bg-gray-900 dark:bg-white mx-auto mt-6"></div>
            </div>

            <!-- Content Area -->
            <div class="bg-white dark:bg-neutral-900 border-4 border-gray-200 dark:border-white/5 p-12 shadow-2xl">
                {{ $slot }}
            </div>

            <!-- Footer Link -->
            <div class="mt-16 text-center">
                <a href="/" class="font-sans font-black text-xs text-gray-400 dark:text-white/30 hover:text-gray-900 dark:hover:text-white transition-colors uppercase tracking-[0.4em] border-b-2 border-gray-200 dark:border-white/5 pb-2 italic">
                    Return to Sanctuary
                </a>
            </div>
        </div>

    </body>
</html>
