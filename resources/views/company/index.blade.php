<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-8 flex justify-between items-center">
            <h1 class="text-3xl font-bold text-gray-900">Perusahaan Saya</h1>
            <a href="{{ route('company.create') }}" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700">
                + Tambah Perusahaan
            </a>
        </div>

        @if($companies->count() > 0)
            <div class="grid grid-cols-1 gap-6">
                @foreach($companies as $company)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                        <div class="p-6">
                            <div class="flex items-start justify-between">
                                <div class="flex items-start space-x-4">
                                    @if($company->logo)
                                        <img src="{{ Storage::url($company->logo) }}" alt="{{ $company->name }}" class="w-16 h-16 object-contain rounded-lg">
                                    @else
                                        <div class="w-16 h-16 bg-indigo-100 rounded-lg flex items-center justify-center">
                                            <span class="text-2xl font-bold text-indigo-600">{{ substr($company->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                    
                                    <div class="flex-1">
                                        <h3 class="text-xl font-semibold text-gray-900 mb-1">{{ $company->name }}</h3>
                                        <p class="text-sm text-indigo-600 mb-2">{{ $company->category }}</p>
                                        <p class="text-gray-600 text-sm mb-3">{{ Str::limit($company->description, 150) }}</p>
                                        
                                        <div class="flex items-center space-x-4 text-sm text-gray-500">
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                </svg>
                                                {{ $company->city }}, {{ $company->province }}
                                            </span>
                                            <span>•</span>
                                            <span>{{ $company->created_at->format('d M Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="ml-4">
                                    {!! $company->status_badge !!}
                                </div>
                            </div>

                            @if($company->status == 'rejected' && $company->rejection_reason)
                                <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                                    <p class="text-sm font-medium text-red-800 mb-1">Alasan Penolakan:</p>
                                    <p class="text-sm text-red-700">{{ $company->rejection_reason }}</p>
                                </div>
                            @endif

                            @if($company->status == 'pending')
                                <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                    <p class="text-sm text-yellow-800">
                                        <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                        </svg>
                                        Perusahaan Anda sedang dalam proses review oleh admin.
                                    </p>
                                </div>
                            @endif

                            <div class="mt-4 flex items-center justify-between pt-4 border-t">
                                <div class="flex space-x-3">
                                    @if($company->status == 'approved')
                                        <a href="{{ route('company.show', $company->slug) }}" target="_blank" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                                            Lihat di Direktori →
                                        </a>
                                    @endif
                                </div>
                                
                                <div class="flex space-x-3">
                                    <a href="{{ route('company.edit', $company) }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm font-medium">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('company.destroy', $company) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-4 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 text-sm font-medium"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus perusahaan ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $companies->links() }}
            </div>
        @else
            <div class="bg-white rounded-lg shadow-md p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900">Belum ada perusahaan</h3>
                <p class="mt-2 text-sm text-gray-500">Mulai dengan menambahkan perusahaan pertama Anda ke direktori BITC.</p>
                <div class="mt-6">
                    <a href="{{ route('company.create') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700">
                        + Tambah Perusahaan
                    </a>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>