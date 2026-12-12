<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Training Institute')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-gray-50 text-gray-900">

<x-navbar />

<main class="flex-1 w-full mx-auto px-4 py-6 md:px-6 md:py-8 lg:max-w-6xl">
    @if (session('success'))
        <div class="mb-4 p-4 rounded-md border border-green-200 bg-green-50 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')
</main>

<footer class="bg-gray-100 border-t border-gray-200 text-gray-500 text-sm text-center py-4 px-4">
    &copy; {{ date('Y') }} Training Institute. All rights reserved.
</footer>

</body>
</html>
