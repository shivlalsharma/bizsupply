@extends('layouts.app')

@section('title', 'Register Business – BizSupply')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Create Your BizSupply Business Account</h1>
            <p class="text-sm text-slate-500 mt-1">Connect with verified Indian stationery manufacturers, wholesalers, and retail buyers.</p>
        </div>

        <form action="{{ route('register') }}" method="POST" data-ajax-form class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">I want to join as <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="flex items-start gap-3 p-3.5 rounded-xl border-2 cursor-pointer transition {{ old('role', $defaultRole) === 'buyer' ? 'border-blue-600 bg-blue-50/50' : 'border-slate-200 hover:border-slate-300' }}">
                        <input type="radio" name="role" value="buyer" class="mt-1 text-blue-600" {{ old('role', $defaultRole) === 'buyer' ? 'checked' : '' }}>
                        <div>
                            <p class="text-sm font-bold text-[#0b1f3a]">Wholesale Buyer</p>
                            <p class="text-xs text-slate-500">Retail shops, schools, offices &amp; corporate procurement</p>
                        </div>
                    </label>
                    <label class="flex items-start gap-3 p-3.5 rounded-xl border-2 cursor-pointer transition {{ old('role', $defaultRole) === 'supplier' ? 'border-blue-600 bg-blue-50/50' : 'border-slate-200 hover:border-slate-300' }}">
                        <input type="radio" name="role" value="supplier" class="mt-1 text-blue-600" {{ old('role', $defaultRole) === 'supplier' ? 'checked' : '' }}>
                        <div>
                            <p class="text-sm font-bold text-[#0b1f3a]">Verified Supplier</p>
                            <p class="text-xs text-slate-500">Manufacturers, wholesalers &amp; regional distributors</p>
                        </div>
                    </label>
                </div>
                <p data-field-error="role" class="hidden mt-1 text-xs text-rose-600"></p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input label="Full Name" name="name" required placeholder="Rajesh Sharma" />
                <x-input label="Business Email" name="email" type="email" required placeholder="rajesh@company.in" />
                <x-input label="Phone / WhatsApp" name="phone" required placeholder="+91 9876543210" />
                <x-input label="Designation" name="designation" placeholder="Proprietor / Purchase Head" />
            </div>

            <div class="pt-3 border-t border-slate-200">
                <h2 class="text-sm font-bold uppercase tracking-wider text-[#0b1f3a] mb-3">Company Details</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-input label="Company / Shop Name" name="company_name" required placeholder="Shree Ganesh Stationers Pvt. Ltd." />
                    <div>
                        <label for="business_type" class="block text-sm font-medium text-slate-700 mb-1">Business Type <span class="text-rose-500">*</span></label>
                        <select name="business_type" id="business_type" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-blue-600 focus:outline-none">
                            <option value="retailer" {{ old('business_type') === 'retailer' ? 'selected' : '' }}>Retail Shop</option>
                            <option value="corporate" {{ old('business_type') === 'corporate' ? 'selected' : '' }}>Corporate / Institution</option>
                            <option value="wholesaler" {{ old('business_type') === 'wholesaler' ? 'selected' : '' }}>Wholesaler</option>
                            <option value="distributor" {{ old('business_type') === 'distributor' ? 'selected' : '' }}>Distributor</option>
                            <option value="manufacturer" {{ old('business_type') === 'manufacturer' ? 'selected' : '' }}>Manufacturer</option>
                        </select>
                        <p data-field-error="business_type" class="hidden mt-1 text-xs text-rose-600"></p>
                    </div>
                    <x-input label="GSTIN (Optional)" name="gst_number" placeholder="27AABCU9603R1ZM" />
                    <x-input label="City" name="city" required placeholder="Mumbai" />
                    <x-input label="State" name="state" required placeholder="Maharashtra" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-slate-200">
                <x-input label="Password" name="password" type="password" required placeholder="Minimum 8 characters" />
                <x-input label="Confirm Password" name="password_confirmation" type="password" required placeholder="Re-enter password" />
            </div>

            <x-button type="submit" variant="navy" class="w-full py-3">
                Create Business Account
            </x-button>
        </form>

        <p class="text-center text-sm text-slate-600 mt-5">
            Already registered? <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:underline">Sign in here</a>
        </p>
    </div>
</div>
@endsection
