<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-100 text-gray-800">
    <div class="container mx-auto p-8">
        <h1 class="text-3xl font-bold">Welcome to the Dashboard 🎉</h1>

        <nav class="mt-6">
            <ul class="space-x-4 flex">
                <li><a href="{{ route('users.index') }}" class="text-blue-600 hover:underline">Users</a></li>
                <li><a href="{{ route('posts.index') }}" class="text-blue-600 hover:underline">Posts</a></li>
            </ul>
        </nav>
    </div>
</body>
</html>
