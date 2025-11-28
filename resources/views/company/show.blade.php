<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Breadcrumb -->
        <div class="mb-6">
            <a href="{{ route('home') }}" class="text-indigo-600 hover:text-indigo-900">
                ← Kembali ke Direktori
            </a>
        </div>

        <!-- Company Header -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-8">
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-8 py-8">
                <div class="flex items-center">
                    @if($company->logo)
                        <img src="{{ Storage::url($company->logo) }}" alt="{{ $company->name }}" class="h-24 w-24 rounded-lg bg-white p-3 object-contain">
                    @else
                        <div class="h-24 w-24 bg-white rounded-lg flex items-center justify-center">
                            <span class="text-4xl font-bold text-indigo-600">{{ substr($company->name, 0, 1) }}</span>
                        </div>
                    @endif
                    <div class="ml-6">
                        <h1 class="text-3xl font-bold text-white mb-2">{{ $company->name }}</h1>
                        <p class="text-indigo-100 text-lg">{{ $company->category }}</p>
                        @if($company->founded_year)
                            <p class="text-indigo-200 text-sm mt-1">Berdiri sejak {{ $company->founded_year }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="px-8 py-6 bg-gray-50 border-b">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <div>
                            <p class="text-xs text-gray-500">Email</p>
                            <a href="mailto:{{ $company->email }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-900">
                                {{ $company->email }}
                            </a>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <div>
                            <p class="text-xs text-gray-500">Telepon</p>
                            <a href="tel:{{ $company->phone }}" class="text-sm font-medium text-gray-900">
                                {{ $company->phone }}
                            </a>
                        </div>
                    </div>

                    @if($company->website)
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                        </svg>
                        <div>
                            <p class="text-xs text-gray-500">Website</p>
                            <a href="{{ $company->website }}" target="_blank" class="text-sm font-medium text-indigo-600 hover:text-indigo-900">
                                {{ Str::limit(str_replace(['https://', 'http://'], '', $company->website), 30) }}
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Main Content -->
            <div class="px-8 py-8">
                <!-- About -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Tentang Perusahaan</h2>
                    <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $company->description }}</p>
                </div>

                <!-- Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <!-- Location -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Lokasi
                        </h3>
                        <p class="text-gray-700">{{ $company->address }}</p>
                        <p class="text-gray-700">{{ $company->city }}, {{ $company->province }} {{ $company->postal_code }}</p>
                    </div>

                    <!-- Company Info -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Informasi Tambahan
                        </h3>
                        <div class="space-y-2">
                            @if($company->employee_count)
                            <div class="flex justify-between">
                                <span class="text-gray-600">Jumlah Karyawan:</span>
                                <span class="font-medium text-gray-900">{{ $company->employee_count }} orang</span>
                            </div>
                            @endif
                            @if($company->founded_year)
                            <div class="flex justify-between">
                                <span class="text-gray-600">Tahun Berdiri:</span>
                                <span class="font-medium text-gray-900">{{ $company->founded_year }}</span>
                            </div>
                            @endif
                            <div class="flex justify-between">
                                <span class="text-gray-600">Kategori:</span>
                                <span class="font-medium text-gray-900">{{ $company->category }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact CTA -->
                <div class="bg-indigo-50 rounded-lg p-6 text-center">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Tertarik Bekerja Sama?</h3>
                    <p class="text-gray-600 mb-4">Hubungi {{ $company->name }} untuk informasi lebih lanjut</p>
                    <div class="flex justify-center space-x-4">
                        <a href="mailto:{{ $company->email }}" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700">
                            Kirim Email
                        </a>
                        <a href="tel:{{ $company->phone }}" class="px-6 py-3 bg-white border-2 border-indigo-600 text-indigo-600 font-semibold rounded-lg hover:bg-indigo-50">
                            Hubungi via Telepon
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Companies -->
        @if($relatedCompanies->count() > 0)
        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Perusahaan Sejenis</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedCompanies as $related)
                    <a href="{{ route('company.show', $related->slug) }}" class="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow overflow-hidden">
                        <div class="p-6">
                            @if($related->logo)
                                <img src="{{ Storage::url($related->logo) }}" alt="{{ $related->name }}" class="w-16 h-16 object-contain mb-4">
                            @else
                                <div class="w-16 h-16 bg-indigo-100 rounded-lg flex items-center justify-center mb-4">
                                    <span class="text-xl font-bold text-indigo-600">{{ substr($related->name, 0, 1) }}</span>
                                </div>
                            @endif
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $related->name }}</h3>
                            <p class="text-sm text-gray-600 line-clamp-2">{{ Str::limit($related->description, 100) }}</p>
                            <div class="mt-3 text-sm text-gray-500">
                                {{ $related->city }}
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</x-app-layout>