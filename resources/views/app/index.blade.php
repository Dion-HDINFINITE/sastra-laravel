@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Selamat Datang, {{ auth()->user()?->username ?? 'Pengguna' }}!</h1>
        
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
        @endif

        <div class="grid md:grid-cols-2 gap-6">
            <!-- Card Portal -->
            <a href="{{ route('portal') }}" class="block bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow p-6 border-l-4 border-blue-500">
                <div class="flex items-center mb-4">
                    <svg class="w-8 h-8 text-blue-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <h2 class="text-xl font-semibold text-gray-800">Portal Pencarian</h2>
                </div>
                <p class="text-gray-600">Cari istilah sastra dari berbagai sumber kamus online</p>
            </a>

            <!-- Card Karya -->
            <a href="{{ route('karya.index') }}" class="block bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow p-6 border-l-4 border-green-500">
                <div class="flex items-center mb-4">
                    <svg class="w-8 h-8 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <h2 class="text-xl font-semibold text-gray-800">Karya Sastra</h2>
                </div>
                <p class="text-gray-600">Kelola koleksi karya sastra Indonesia</p>
            </a>
        </div>

        <!-- Info Section -->
        <div class="mt-8 bg-blue-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-3">Tentang Aplikasi</h3>
            <p class="text-gray-700">
                Portal Sastra Indonesia adalah aplikasi untuk membantu pencarian istilah-istilah sastra 
                dan pengelolaan database karya sastra Indonesia. Gunakan menu di atas untuk navigasi.
            </p>
        </div>
    </div>
</div>
@endsection