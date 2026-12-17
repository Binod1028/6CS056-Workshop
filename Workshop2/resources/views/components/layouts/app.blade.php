@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Training Institute</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrftoken" content="{{ csrf_token() }}">
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 flex flex-col">
    <x-navbar />

    <main class="w-full max-w-7xl mx-auto flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-10">
        <x-alert />
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
