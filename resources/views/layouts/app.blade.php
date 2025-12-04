<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Sastra Indonesia')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @stack('styles')
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-6">
                    <a href="{{ url('/app') }}" class="text-xl font-bold text-blue-600">
                        Portal Sastra
                    </a>
                    
                    <!-- Navigation Links -->
                    <div class="hidden md:flex space-x-4">
                        <a href="{{ route('portal') }}" class="text-gray-700 hover:text-blue-600 transition {{ request()->routeIs('portal*') ? 'font-semibold text-blue-600' : '' }}">
                            Portal
                        </a>
                        <a href="{{ route('karya.index') }}" class="text-gray-700 hover:text-blue-600 transition {{ request()->routeIs('karya*') ? 'font-semibold text-blue-600' : '' }}">
                            Karya Sastra
                        </a>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <span class="text-gray-600 text-sm">{{ auth()->user()?->username ?? 'Guest' }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded transition">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>