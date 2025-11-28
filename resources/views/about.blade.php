@extends('layouts.app')

@section('title', 'About Us')

@section('content')
<div class="bg-gradient-to-r from-red-600 to-amber-600 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl font-bold text-white mb-4">About BITC Directory</h1>
        <p class="text-xl text-red-100 max-w-3xl mx-auto">
            Platform direktori bisnis terpercaya yang menghubungkan perusahaan dan profesional di seluruh Indonesia
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <!-- Mission & Vision -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
        <div class="bg-white rounded-xl shadow-md p-8">
            <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-amber-500 rounded-xl flex items-center justify-center mb-6">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Our Mission</h2>
            <p class="text-gray-600 leading-relaxed">
                Menyediakan platform yang mudah diakses dan terpercaya untuk membantu bisnis Indonesia berkembang melalui visibilitas online yang lebih baik dan koneksi yang bermakna.
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-md p-8">
            <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-amber-500 rounded-xl flex items-center justify-center mb-6">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Our Vision</h2>
            <p class="text-gray-600 leading-relaxed">
                Menjadi platform direktori bisnis terdepan di Indonesia yang memberdayakan ribuan perusahaan untuk tumbuh dan sukses di era digital.
            </p>
        </div>
    </div>

    <!-- Why Choose Us -->
    <div class="mb-16">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Why Choose Us</h2>
            <p class="text-xl text-gray-600">Keunggulan yang kami tawarkan untuk bisnis Anda</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-red-500 to-amber-500 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Fast & Easy</h3>
                <p class="text-gray-600">
                    Proses pendaftaran yang cepat dan mudah. Perusahaan Anda bisa online dalam hitungan menit.
                </p>
            </div>

            <div class="text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-red-500 to-amber-500 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Verified & Trusted</h3>
                <p class="text-gray-600">
                    Setiap perusahaan diverifikasi oleh tim kami untuk memastikan kualitas dan kredibilitas.
                </p>
            </div>

            <div class="text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-red-500 to-amber-500 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Wide Reach</h3>
                <p class="text-gray-600">
                    Jangkauan luas ke seluruh Indonesia dengan traffic tinggi dari calon klien potensial.
                </p>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="bg-gradient-to-r from-red-600 to-amber-600 rounded-2xl shadow-xl p-12 text-white mb-16">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-5xl font-bold mb-2">1000+</div>
                <div class="text-red-100">Companies Listed</div>
            </div>
            <div>
                <div class="text-5xl font-bold mb-2">50+</div>
                <div class="text-red-100">Business Categories</div>
            </div>
            <div>
                <div class="text-5xl font-bold mb-2">100+</div>
                <div class="text-red-100">Cities Covered</div>
            </div>
            <div>
                <div class="text-5xl font-bold mb-2">24/7</div>
                <div class="text-red-100">Support Available</div>
            </div>
        </div>
    </div>

    <!-- How It Works -->
    <div class="mb-16">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">How It Works</h2>
            <p class="text-xl text-gray-600">3 langkah mudah untuk bergabung dengan kami</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="relative">
                <div class="bg-white rounded-xl shadow-md p-8 text-center">
                    <div class="w-16 h-16 bg-red-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6">1</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Register Account</h3>
                    <p class="text-gray-600">Buat akun gratis dan verifikasi email Anda</p>
                </div>
                <div class="hidden md:block absolute top-1/2 right-0 transform translate-x-1/2 -translate-y-1/2">
                    <svg class="w-8 h-8 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </div>
            </div>

            <div class="relative">
                <div class="bg-white rounded-xl shadow-md p-8 text-center">
                    <div class="w-16 h-16 bg-amber-500 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6">2</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Submit Company</h3>
                    <p class="text-gray-600">Lengkapi profil perusahaan Anda dengan detail lengkap</p>
                </div>
                <div class="hidden md:block absolute top-1/2 right-0 transform translate-x-1/2 -translate-y-1/2">
                    <svg class="w-8 h-8 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </div>
            </div>

            <div>
                <div class="bg-white rounded-xl shadow-md p-8 text-center">
                    <div class="w-16 h-16 bg-green-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6">3</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Get Approved</h3>
                    <p class="text-gray-600">Tim kami akan review dan approve perusahaan Anda</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA -->
    <div class="text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">Ready to Get Started?</h2>
        <p class="text-xl text-gray-600 mb-8">Bergabunglah dengan ribuan perusahaan lainnya hari ini</p>
        <a href="{{ route('register') }}" class="inline-block bg-gradient-to-r from-red-600 to-amber-500 text-white px-8 py-4 rounded-lg font-bold text-lg hover:shadow-xl transition">
            Register Now
        </a>
    </div>
</div>
@endsection