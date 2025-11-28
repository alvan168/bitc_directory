@extends('layouts.app')

@section('title', 'Company Directory')

@section('content')
<div class="bg-gradient-to-r from-red-600 to-amber-600 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold text-white mb-4">Company Directory</h1>
        <p class="text-xl text-red-100">Temukan perusahaan terbaik di Indonesia</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar Filters -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Filters</h3>
                
                <form method="GET" action="{{ route('directory') }}">
                    <!-- Search -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Search</label>
                        <input 
                            type="text" 
                            name="search" 
                            value="{{ request('search') }}"
                            placeholder="Company name..." 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                        >
                    </div>

                    <!-- Category -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Category</label>
                        <select name="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- City -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">City</label>
                        <select name="city" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                            <option value="">All Cities</option>
                            @foreach($cities as $cityOption)
                                <option value="{{ $cityOption }}" {{ request('city') == $cityOption ? 'selected' : '' }}>
                                    {{ $cityOption }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-red-600 to-amber-500 text-white py-2 rounded-lg font-semibold hover:shadow-lg transition">
                        Apply Filters
                    </button>
                    
                    @if(request()->hasAny(['search', 'category', 'city']))
                        <a href="{{ route('directory') }}" class="block text-center mt-3 text-red-600 hover:text-red-700 font-medium">
                            Clear Filters
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <!-- Companies List -->
        <div class="lg:col-span-3">
            <div class="mb-6 flex items-center justify-between">
                <p class="text-gray-600">
                    Showing <span class="font-semibold">{{ $companies->total() }}</span> companies
                </p>
            </div>

            @if($companies->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($companies as $company)
                    <a href="{{ route('company.show', $company->slug) }}" class="bg-white border-2 border-gray-200 rounded-xl p-6 hover:shadow-xl hover:border-red-300 transition group">
                        <div class="flex items-start space-x-4 mb-4">
                            @if($company->logo)
                                <img src="{{ asset('storage/' . $company->logo) }}" alt="{{ $company->name }}" class="w-16 h-16 rounded-lg object-cover">
                            @else
                                <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-amber-500 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <span class="text-white font-bold text-2xl">{{ substr($company->name, 0, 1) }}</span>
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold text-lg text-gray-800 group-hover:text-red-600 transition mb-1 truncate">
                                    {{ $company->name }}
                                </h3>
                                <span class="inline-block px-3 py-1 text-xs font-semibold bg-amber-100 text-amber-800 rounded-full">
                                    {{ $company->category }}
                                </span>
                            </div>
                        </div>
                        
                        <p class="text-gray-600 mb-4 line-clamp-2">{{ Str::limit($company->description, 100) }}</p>
                        
                        <div class="space-y-2">
                            <div class="flex items-center text-sm text-gray-500">
                                <svg class="w-4 h-4 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                {{ $company->city }}, {{ $company->province }}
                            </div>
                            
                            @if($company->website)
                            <div class="flex items-center text-sm text-gray-500">
                                <svg class="w-4 h-4 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                                </svg>
                                {{ parse_url($company->website, PHP_URL_HOST) }}
                            </div>
                            @endif
                        </div>
                    </a>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $companies->links() }}
                </div>
            @else
                <div class="bg-white rounded-xl shadow-md p-12 text-center">
                    <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">No companies found</h3>
                    <p class="text-gray-600 mb-6">Try adjusting your filters or search terms</p>
                    <a href="{{ route('directory') }}" class="inline-block bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition">
                        Clear Filters
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection