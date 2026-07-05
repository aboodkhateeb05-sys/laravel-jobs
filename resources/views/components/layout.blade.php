<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title ?? "laravel" }}</title>

        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    </head>
    <body>
        <!-- Include this script tag or install `@tailwindplus/elements` via npm: -->
        <!-- <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script> -->
        <!--
        This example requires updating your template:

        ```
        <html class="h-full bg-gray-900">
        <body class="h-full">
        ```
        -->
        <div class="min-h-full">
        <nav class="bg-gray-800/50">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <div class="flex items-center">
                <div class="shrink-0">
                    <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500" alt="Your Company" class="size-8" />
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <x-nav  aria-current="page" href="/" :active="request()->is('/')">Dashboard</x-nav>
                        <x-nav :active="request()->is('about')" aria-current="page" href="about">About</x-nav>
                        <x-nav :active="request()->is('contact')" aria-current="page" href="contact">Contact Us</x-nav>
                        <x-nav :active="request()->is('blog')" aria-current="page" href="/blog">blog</x-nav>
                    </div>
                </div>
                </div>
            </div>
            </div>

            <el-disclosure id="mobile-menu" visible class="block md:visible">
                <div class="border-t border-white/10 pt-4 pb-3">
                    @auth
                        <span class="text-gray-400 mr-4">{{ Auth::user()->name }}</span>
                        <form action="/logout" method="POST">
                            @csrf
                            <button class="bg-gray text-gray-400 "> logout</button>

                        </form>
                    @else
                        <a href="/signup" class="text-gray-400 px-2">sign up</a>
                        <a href="/login" class="text-gray-400 px-2">login</a>
                    @endAuth
                </div>
            </el-disclosure>
        </nav>

        @if(isset($title))
            <header class="relative bg-gray-800 after:pointer-events-none after:absolute after:inset-x-0 after:inset-y-0 after:border-y after:border-white/10">
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-bold tracking-tight text-white">{{$title}}</h1>
                </div>
            </header>
        @endif
        <main>
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            {{$slot}}
            </div>
        </main>
        </div>
    </body>
</html>
