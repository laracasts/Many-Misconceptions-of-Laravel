<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <title>{{ $title ?? 'Posts' }}</title>

    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-900 dark:bg-gray-900 dark:text-gray-100">
    <main class="max-w-4xl mx-auto px-6 py-10">
        {{ $slot }}
    </main>
</body>
</html>