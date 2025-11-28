@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<div class="relative bg-gradient-to-br from-red-600 via-red-700 to-amber-600 text-white overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            <path fill="currentColor" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,149.3C960,160,1056,160,1152,138.7C1248,117,1344,75,1392,53.3L1440,32L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="text-center">
            <h1 class="text-5xl md:text-6xl font-bold mb-6">
                Discover Indonesian <span class="text-amber-300">Businesses</span>
            </h1>
            <p class="text-xl md:text-2xl mb-8 text-red-100">
                Platform direktori bisnis terpercaya untuk menghubungkan perusahaan di seluruh Indonesia
            </p>
            
            <!-- Search Bar -->
            <div class="max-w-3xl mx-auto">
                <form action="{{ route('directory') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                    <input 
                        type="text" 
                        name="search" 
                        placeholder="Cari perusahaan, kategori, atau lokasi..." 
                        class="flex-1 px-6 py-4 rounded-lg text-gray-800 text-lg focus:outline-none focus:ring-4 focus:ring-amber-300"
                    >
                    <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white px-8 py-4 rounded-lg font-semibold text-lg transition shadow-lg">
                        Search
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Stats Section -->
<div class="bg-white py-12 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div class="p-6">
                <div class="text-5xl font-bold text-red-600 mb-2">{{ $stats['total_companies'] }}+</div>
                <div class="text-gray-600 text-lg">Perusahaan Terdaftar</div>
            </div>
            <div class="p-6">
                <div class="text-5xl font-bold text-amber-500 mb-2">{{ $stats['total_categories'] }}+</div>
                <div class="text-gray-600 text-lg">Kategori Bisnis</div>
            </div>
            <div class="p-6">
                <div class="text-5xl font-bold text-red-600 mb-2">{{ $stats['total_cities'] }}+</div>
                <div class="text-gray-600 text-lg">Kota di Indonesia</div>
            </div>
        </div>
    </div>
</div>

<!-- Categories Section -->
<div class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Browse by Category</h2>
            <p class="text-xl text-gray-600">Temukan perusahaan berdasarkan kategori industri</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($categories as $category)
            <a href="{{ route('directory', ['category' => $category]) }}" class="bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition group">
                <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-amber-500 rounded-lg flex items-center justify-center mb-4 group-hover:scale-110 transition">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <h3 class="font-semibold text-gray-800 group-hover:text-red-600 transition">{{ $category }}</h3>
            </a>
            @endforeach
        </div>
    </div>
</div>

<!-- Featured Companies -->
<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Featured Companies</h2>
            <p class="text-xl text-gray-600">Perusahaan terbaru yang bergabung dengan kami</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($featuredCompanies as $company)
            <a href="{{ route('company.show', $company->slug) }}" class="bg-white border-2 border-gray-200 rounded-xl p-6 hover:shadow-xl hover:border-red-300 transition group">
                <div class="flex items-start space-x-4 mb-4">
                    @if($company->logo)
                        <img src="{{ asset('storage/' . $company->logo) }}" alt="{{ $company->name }}" class="w-16 h-16 rounded-lg object-cover">
                    @else
                        <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-amber-500 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-2xl">{{ substr($company->name, 0, 1) }}</span>
                        </div>
                    @endif
                    <div class="flex-1">
                        <h3 class="font-bold text-lg text-gray-800 group-hover:text-red-600 transition mb-1">{{ $company->name }}</h3>
                        <span class="inline-block px-3 py-1 text-xs font-semibold bg-amber-100 text-amber-800 rounded-full">{{ $company->category }}</span>
                    </div>
                </div>
                <p class="text-gray-600 mb-4 line-clamp-2">{{ Str::limit($company->description, 100) }}</p>
                <div class="flex items-center text-sm text-gray-500">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    {{ $company->city }}, {{ $company->province }}
                </div>
            </a>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('directory') }}" class="inline-block bg-gradient-to-r from-red-600 to-amber-500 text-white px-8 py-3 rounded-lg font-semibold hover:shadow-lg transition">
                View All Companies
            </a>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="bg-gradient-to-r from-red-600 to-amber-600 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-white mb-4">Daftarkan Perusahaan Anda</h2>
        <p class="text-xl text-red-100 mb-8">Bergabunglah dengan ribuan perusahaan lainnya dan tingkatkan visibilitas bisnis Anda</p>
        <a href="{{ route('register') }}" class="inline-block bg-white text-red-600 px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition shadow-xl">
            Get Started Now
        </a>
    </div>
</div>
@endsection