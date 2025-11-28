@extends('layouts.app')

@section('title', 'Edit Company')

@section('content')
<div class="bg-gradient-to-r from-red-600 to-amber-600 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-white">Edit Company</h1>
        <p class="text-red-100">Update your company information</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @if($company->status === 'rejected')
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Company was rejected</h3>
                    <div class="mt-2 text-sm text-red-700">
                        <p><strong>Reason:</strong> {{ $company->rejection_reason }}</p>
                        <p class="mt-2">Please update the information and resubmit for approval.</p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-md p-8">
        <form action="{{ route('company.update', $company) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Company Logo -->
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Company Logo</label>
                <div class="flex items-center space-x-6">
                    <div id="preview" class="w-24 h-24 bg-gray-100 rounded-lg flex items-center justify-center border-2 border-dashed border-gray-300 overflow-hidden">
                        @if($company->logo)
                            <img src="{{ asset('storage/' . $company->logo) }}" class="w-full h-full object-cover">
                        @else
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        @endif
                    </div>
                    <div>
                        <input 
                            type="file" 
                            id="logo" 
                            name="logo" 
                            accept="image/*"
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100"
                            onchange="previewImage(event)"
                        >
                        <p class="text-xs text-gray-500 mt-1">PNG, JPG up to 2MB (Leave empty to keep current logo)</p>
                    </div>
                </div>
                @error('logo')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Company Name -->
            <div class="mb-6">
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Company Name <span class="text-red-500">*</span></label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    value="{{ old('name', $company->name) }}"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('name') border-red-500 @enderror"
                >
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Category -->
            <div class="mb-6">
                <label for="category" class="block text-sm font-semibold text-gray-700 mb-2">Category <span class="text-red-500">*</span></label>
                <select 
                    id="category" 
                    name="category" 
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('category') border-red-500 @enderror"
                >
                    <option value="">Select Category</option>
                    <option value="IT Services" {{ old('category', $company->category) == 'IT Services' ? 'selected' : '' }}>IT Services</option>
                    <option value="Software Development" {{ old('category', $company->category) == 'Software Development' ? 'selected' : '' }}>Software Development</option>
                    <option value="Consulting" {{ old('category', $company->category) == 'Consulting' ? 'selected' : '' }}>Consulting</option>
                    <option value="Manufacturing" {{ old('category', $company->category) == 'Manufacturing' ? 'selected' : '' }}>Manufacturing</option>
                    <option value="Trading" {{ old('category', $company->category) == 'Trading' ? 'selected' : '' }}>Trading</option>
                    <option value="Finance" {{ old('category', $company->category) == 'Finance' ? 'selected' : '' }}>Finance</option>
                    <option value="Healthcare" {{ old('category', $company->category) == 'Healthcare' ? 'selected' : '' }}>Healthcare</option>
                    <option value="Education" {{ old('category', $company->category) == 'Education' ? 'selected' : '' }}>Education</option>
                    <option value="Real Estate" {{ old('category', $company->category) == 'Real Estate' ? 'selected' : '' }}>Real Estate</option>
                    <option value="Other" {{ old('category', $company->category) == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('category')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div class="mb-6">
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Company Description <span class="text-red-500">*</span></label>
                <textarea 
                    id="description" 
                    name="description" 
                    rows="5" 
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('description') border-red-500 @enderror"
                >{{ old('description', $company->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Contact Information -->
            <div class="border-t border-gray-200 pt-6 mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Contact Information</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email', $company->email) }}"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('email') border-red-500 @enderror"
                        >
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">Phone <span class="text-red-500">*</span></label>
                        <input 
                            type="text" 
                            id="phone" 
                            name="phone" 
                            value="{{ old('phone', $company->phone) }}"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('phone') border-red-500 @enderror"
                        >
                        @error('phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6">
                    <label for="website" class="block text-sm font-semibold text-gray-700 mb-2">Website</label>
                    <input 
                        type="url" 
                        id="website" 
                        name="website" 
                        value="{{ old('website', $company->website) }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('website') border-red-500 @enderror"
                    >
                    @error('website')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Address -->
            <div class="border-t border-gray-200 pt-6 mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Address</h3>
                
                <div class="mb-6">
                    <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">Street Address <span class="text-red-500">*</span></label>
                    <textarea 
                        id="address" 
                        name="address" 
                        rows="2" 
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('address') border-red-500 @enderror"
                    >{{ old('address', $company->address) }}</textarea>
                    @error('address')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="city" class="block text-sm font-semibold text-gray-700 mb-2">City <span class="text-red-500">*</span></label>
                        <input 
                            type="text" 
                            id="city" 
                            name="city" 
                            value="{{ old('city', $company->city) }}"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('city') border-red-500 @enderror"
                        >
                        @error('city')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="province" class="block text-sm font-semibold text-gray-700 mb-2">Province <span class="text-red-500">*</span></label>
                        <input 
                            type="text" 
                            id="province" 
                            name="province" 
                            value="{{ old('province', $company->province) }}"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('province') border-red-500 @enderror"
                        >
                        @error('province')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="postal_code" class="block text-sm font-semibold text-gray-700 mb-2">Postal Code</label>
                        <input 
                            type="text" 
                            id="postal_code" 
                            name="postal_code" 
                            value="{{ old('postal_code', $company->postal_code) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('postal_code') border-red-500 @enderror"
                        >
                        @error('postal_code')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="border-t border-gray-200 pt-6 mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Additional Information</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="employee_count" class="block text-sm font-semibold text-gray-700 mb-2">Number of Employees</label>
                        <input 
                            type="number" 
                            id="employee_count" 
                            name="employee_count" 
                            value="{{ old('employee_count', $company->employee_count) }}"
                            min="1"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('employee_count') border-red-500 @enderror"
                        >
                        @error('employee_count')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="founded_year" class="block text-sm font-semibold text-gray-700 mb-2">Founded Year</label>
                        <input 
                            type="number" 
                            id="founded_year" 
                            name="founded_year" 
                            value="{{ old('founded_year', $company->founded_year) }}"
                            min="1900"
                            max="{{ date('Y') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('founded_year') border-red-500 @enderror"
                        >
                        @error('founded_year')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('dashboard') }}" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button 
                    type="submit" 
                    class="px-6 py-3 bg-gradient-to-r from-red-600 to-amber-500 text-white rounded-lg font-semibold hover:shadow-lg transition"
                >
                    Update Company
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(event) {
    const preview = document.getElementById('preview');
    const file = event.target.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover rounded-lg">`;
        }
        reader.readAsDataURL(file);
    }
}
</script>
@endsection