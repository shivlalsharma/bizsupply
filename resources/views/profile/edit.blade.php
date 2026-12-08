@extends('layouts.dashboard')

@section('title', 'Business Profile – BizSupply')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Account &amp; Business Profile</h1>
        <p class="text-sm text-slate-500 mt-1">Manage your personal credentials, company details, GST information, and shipping addresses.</p>
    </div>

    <!-- Personal Account Settings -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
        <h2 class="text-base font-bold text-[#0b1f3a] mb-4">Personal Credentials</h2>
        <form action="{{ route('profile.user.update') }}" method="POST" data-ajax-form data-no-redirect="true" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf
            @method('PUT')
            <x-input label="Full Name" name="name" :value="$user->name" required />
            <x-input label="Email Address" name="email" type="email" :value="$user->email" required />
            <x-input label="Phone" name="phone" :value="$user->phone" required />
            <div></div>
            <x-input label="Current Password (optional)" name="current_password" type="password" />
            <x-input label="New Password (optional)" name="new_password" type="password" />
            <x-input label="Confirm New Password" name="new_password_confirmation" type="password" />
            <div class="sm:col-span-2 flex justify-end pt-2">
                <x-button type="submit" variant="primary">Save Personal Details</x-button>
            </div>
        </form>
    </div>

    <!-- Company Profile -->
    @if ($company)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-base font-bold text-[#0b1f3a]">Company Profile</h2>
                    <p class="text-xs text-slate-500">Shown on your public supplier/buyer records and quotations</p>
                </div>
                <x-status-badge :status="$company->verification_status" />
            </div>

            <form action="{{ route('profile.company.update') }}" method="POST" enctype="multipart/form-data" data-ajax-form data-no-redirect="true" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @csrf
                @method('PUT')
                <x-input label="Company Name" name="name" :value="$company->name" required />
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Business Type</label>
                    <select name="business_type" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                        @foreach (['manufacturer', 'wholesaler', 'distributor', 'retailer', 'corporate'] as $bt)
                            <option value="{{ $bt }}" {{ $company->business_type === $bt ? 'selected' : '' }}>{{ ucfirst($bt) }}</option>
                        @endforeach
                    </select>
                </div>
                <x-input label="GST Number" name="gst_number" :value="$company->gst_number" />
                <x-input label="PAN Number" name="pan_number" :value="$company->pan_number" />
                <x-input label="Company Email" name="email" type="email" :value="$company->email" />
                <x-input label="Company Phone" name="phone" :value="$company->phone" />
                <x-input label="Website" name="website" :value="$company->website" placeholder="https://example.in" />
                <x-input label="Established Year" name="established_year" type="number" :value="$company->established_year" />
                <x-input label="City" name="city" :value="$company->city" required />
                <x-input label="State" name="state" :value="$company->state" required />
                <x-input label="Employees" name="employee_count" :value="$company->employee_count" placeholder="e.g. 50-100" />
                <x-input label="Annual Turnover" name="annual_turnover" :value="$company->annual_turnover" placeholder="e.g. ₹5 Cr - ₹10 Cr" />
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Company Logo</label>
                    <input type="file" name="logo" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:font-semibold">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Profile Banner</label>
                    <input type="file" name="banner" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:font-semibold">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">About Company</label>
                    <textarea name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ $company->description }}</textarea>
                </div>
                <div class="sm:col-span-2 flex justify-end">
                    <x-button type="submit" variant="navy">Update Company Profile</x-button>
                </div>
            </form>
        </div>
    @endif

    <!-- Addresses -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-[#0b1f3a]">Saved Shipping &amp; Billing Addresses</h2>
            <x-button size="sm" variant="secondary" onclick="document.getElementById('add-address-modal').classList.remove('hidden')">
                <i data-lucide="plus" class="w-4 h-4"></i> Add Address
            </x-button>
        </div>

        @if ($addresses->isEmpty())
            <p class="text-sm text-slate-500">No saved addresses yet. Add a shipping or warehouse address for fast bulk checkout.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($addresses as $address)
                    <div class="border border-slate-200 rounded-xl p-4 flex justify-between gap-3">
                        <div class="text-sm">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="font-bold text-[#0b1f3a]">{{ $address->label ?: ucfirst($address->type) }}</span>
                                <span class="text-[11px] uppercase font-semibold px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $address->type }}</span>
                                @if ($address->is_default)
                                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded bg-blue-100 text-blue-700">Default</span>
                                @endif
                            </div>
                            <p class="font-medium text-slate-700">{{ $address->contact_name }} • {{ $address->contact_phone }}</p>
                            <p class="text-xs text-slate-500 mt-1">{{ $address->formatted }}</p>
                        </div>
                        <form action="{{ route('profile.addresses.destroy', $address) }}" method="POST" data-ajax-form data-reload-on-success="true">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:bg-rose-50 p-1.5 rounded-lg cursor-pointer" title="Delete">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<x-modal id="add-address-modal" title="Add New Business Address">
    <form action="{{ route('profile.addresses.store') }}" method="POST" data-ajax-form data-reload-on-success="true" data-close-modal="add-address-modal" class="space-y-3">
        @csrf
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Type</label>
                <select name="type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="shipping">Shipping</option>
                    <option value="billing">Billing</option>
                    <option value="warehouse">Warehouse</option>
                    <option value="registered">Registered Office</option>
                </select>
            </div>
            <x-input label="Label" name="label" placeholder="Main Store / Warehouse" />
        </div>
        <div class="grid grid-cols-2 gap-3">
            <x-input label="Contact Name" name="contact_name" required />
            <x-input label="Contact Phone" name="contact_phone" required />
        </div>
        <x-input label="Address Line 1" name="address_line_1" required />
        <x-input label="Address Line 2" name="address_line_2" />
        <div class="grid grid-cols-3 gap-3">
            <x-input label="City" name="city" required />
            <x-input label="State" name="state" required />
            <x-input label="PIN Code" name="postal_code" required />
        </div>
        <label class="inline-flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="is_default" value="1" class="rounded border-slate-300 text-blue-600">
            Set as default address
        </label>
        <div class="flex justify-end gap-2 pt-2">
            <x-button variant="secondary" onclick="document.getElementById('add-address-modal').classList.add('hidden')">Cancel</x-button>
            <x-button type="submit" variant="navy">Save Address</x-button>
        </div>
    </form>
</x-modal>
@endsection
