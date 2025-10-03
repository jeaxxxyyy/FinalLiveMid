<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Livewire App</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    @livewireStyles
</head>
<body class="antialiased bg-gray-100">
    <div>
        {{-- Navbar --}}
        <nav class="bg-blue-600 p-4 text-white">
            <a href="{{ route('dashboard') }}" class="mr-4">Dashboard</a>
            <a href="{{ route('users.index') }}" class="mr-4">Users</a>
            <a href="{{ route('posts.index') }}">Posts</a>
        </nav>

        {{-- Main content --}}
        <main class="p-6">
            @yield('content')
        </main>
    </div>

    @livewireScripts
</body>
</html>
