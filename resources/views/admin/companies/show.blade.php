@extends('layouts.app')

@section('title', 'Review Company - ' . $company->name)

@section('content')
<div class="bg-gradient-to-r from-red-600 to-amber-600 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Review Company</h1>
                <p class="text-red-100">Review and approve/reject company submission</p>
            </div>
            <a href="{{ route('admin.companies.index') }}" class="inline-flex items-center px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-lg transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to List
            </a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
            <p class="text-green-800">{{ session('success') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Company Info -->
            <div class="bg-white rounded-xl shadow-md p-8">
                <div class="flex items-start space-x-6 mb-6">
                    @if($company->logo)
                        <img src="{{ asset('storage/' . $company->logo) }}" alt="{{ $company->name }}" class="w-24 h-24 rounded-xl object-cover">
                    @else
                        <div class="w-24 h-24 bg-gradient-to-br from-red-500 to-amber-500 rounded-xl flex items-center justify-center">
                            <span class="text-white font-bold text-4xl">{{ substr($company->name, 0, 1) }}</span>
                        </div>
                    @endif
                    <div class="flex-1">
                        <h2 class="text-2xl font-bold text-gray-800 mb-2">{{ $company->name }}</h2>
                        <div class="flex flex-wrap items-center gap-3 mb-2">
                            <span class="px-3 py-1 text-sm font-semibold bg-amber-100 text-amber-800 rounded-full">
                                {{ $company->category }}
                            </span>
                            @if($company->status === 'approved')
                                <span class="px-3 py-1 text-sm font-semibold bg-green-100 text-green-800 rounded-full">Approved</span>
                            @elseif($company->status === 'pending')
                                <span class="px-3 py-1 text-sm font-semibold bg-yellow-100 text-yellow-800 rounded-full">Pending Review</span>
                            @else
                                <span class="px-3 py-1 text-sm font-semibold bg-red-100 text-red-800 rounded-full">Rejected</span>
                            @endif
                        </div>
                        <div class="flex flex-wrap gap-4 text-sm text-gray-600">
                            @if($company->founded_year)
                                <span>Founded {{ $company->founded_year }}</span>
                            @endif
                            @if($company->employee_count)
                                <span>{{ $company->employee_count }} Employees</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-3">Description</h3>
                    <p class="text-gray-600 leading-relaxed">{{ $company->description }}</p>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="bg-white rounded-xl shadow-md p-8">
                <h3 class="text-xl font-bold text-gray-800 mb-6">Contact Information</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                        <a href="mailto:{{ $company->email }}" class="text-red-600 hover:text-red-700">{{ $company->email }}</a>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Phone</label>
                        <a href="tel:{{ $company->phone }}" class="text-red-600 hover:text-red-700">{{ $company->phone }}</a>
                    </div>

                    @if($company->website)
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Website</label>
                        <a href="{{ $company->website }}" target="_blank" class="text-red-600 hover:text-red-700 flex items-center">
                            {{ $company->website }}
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                            </svg>
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Address -->
            <div class="bg-white rounded-xl shadow-md p-8">
                <h3 class="text-xl font-bold text-gray-800 mb-6">Address</h3>
                
                <div class="space-y-2 text-gray-600">
                    <p>{{ $company->address }}</p>
                    <p>{{ $company->city }}, {{ $company->province }} {{ $company->postal_code }}</p>
                </div>
            </div>

            <!-- Rejection Reason (if rejected) -->
            @if($company->status === 'rejected' && $company->rejection_reason)
            <div class="bg-red-50 border-l-4 border-red-500 p-6 rounded-lg">
                <h3 class="text-lg font-bold text-red-800 mb-2">Rejection Reason</h3>
                <p class="text-red-700">{{ $company->rejection_reason }}</p>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Owner Info -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Company Owner</h3>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Name</label>
                        <p class="text-gray-600">{{ $company->user->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                        <p class="text-gray-600">{{ $company->user->email }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Member Since</label>
                        <p class="text-gray-600">{{ $company->user->created_at->format('d M Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Submission Info -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Submission Info</h3>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Submitted</label>
                        <p class="text-gray-600">{{ $company->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Last Updated</label>
                        <p class="text-gray-600">{{ $company->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                    @if($company->approved_at)
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Approved On</label>
                        <p class="text-gray-600">{{ $company->approved_at->format('d M Y, H:i') }}</p>
                    </div>
                    @endif
                    @if($company->approvedBy)
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Approved By</label>
                        <p class="text-gray-600">{{ $company->approvedBy->name }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            @if($company->status === 'pending')
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Review Actions</h3>
                
                <!-- Approve Button -->
                <form action="{{ route('admin.companies.approve', $company) }}" method="POST" class="mb-4">
                    @csrf
                    <button 
                        type="submit" 
                        class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition flex items-center justify-center"
                        onclick="return confirm('Are you sure you want to approve this company?')"
                    >
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Approve Company
                    </button>
                </form>

                <!-- Reject Form -->
                <button 
                    onclick="document.getElementById('rejectModal').classList.remove('hidden')"
                    class="w-full bg-red-600 text-white py-3 rounded-lg font-semibold hover:bg-red-700 transition flex items-center justify-center"
                >
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Reject Company
                </button>
            </div>
            @endif

            <!-- Edit Company Button -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Quick Actions</h3>
                <a 
                    href="{{ route('admin.companies.edit', $company) }}" 
                    class="block w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition text-center mb-3"
                >
                    Edit Company
                </a>
            </div>

            <!-- Delete Button (Always available for admin) -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Danger Zone</h3>
                <form action="{{ route('admin.companies.destroy', $company) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button 
                        type="submit" 
                        class="w-full bg-gray-200 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-300 transition"
                        onclick="return confirm('Are you sure you want to delete this company? This action cannot be undone.')"
                    >
                        Delete Company
                    </button>
                </form>
            </div>

            <!-- View Public Page -->
            @if($company->status === 'approved')
            <div class="bg-gradient-to-br from-red-600 to-amber-600 rounded-xl shadow-md p-6 text-white">
                <h3 class="text-lg font-bold mb-4">Public Page</h3>
                <a 
                    href="{{ route('company.show', $company->slug) }}" 
                    target="_blank"
                    class="block bg-white bg-opacity-20 hover:bg-opacity-30 text-center py-3 rounded-lg font-semibold transition"
                >
                    View Public Profile
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Reject Company</h3>
        <form action="{{ route('admin.companies.reject', $company) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="rejection_reason" class="block text-sm font-semibold text-gray-700 mb-2">
                    Rejection Reason <span class="text-red-500">*</span>
                </label>
                <textarea 
                    id="rejection_reason" 
                    name="rejection_reason" 
                    rows="4" 
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                    placeholder="Please provide a reason for rejection (minimum 10 characters)..."
                ></textarea>
            </div>
            <div class="flex items-center justify-end space-x-3">
                <button 
                    type="button" 
                    onclick="document.getElementById('rejectModal').classList.add('hidden')"
                    class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition"
                >
                    Cancel
                </button>
                <button 
                    type="submit" 
                    class="px-6 py-2 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition"
                >
                    Reject Company
                </button>
            </div>
        </form>
    </div>
</div>
@endsection