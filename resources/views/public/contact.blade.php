@extends('layouts.app')

@section('title', 'Contact Us – BizSupply')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid lg:grid-cols-12 gap-8">
    <div class="lg:col-span-5 space-y-5">
        <span class="text-xs font-bold uppercase tracking-wider text-blue-600">B2B Trade Desk</span>
        <h1 class="text-3xl font-extrabold text-[#0b1f3a]">Get in Touch With BizSupply</h1>
        <p class="text-sm text-slate-600 leading-relaxed">
            Need help onboarding your manufacturing unit, verifying GST credentials, or placing an enterprise stationery tender? Reach out to our team.
        </p>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-4 text-sm">
            <div class="flex items-start gap-3">
                <i data-lucide="map-pin" class="w-5 h-5 text-blue-600 shrink-0 mt-0.5"></i>
                <div>
                    <p class="font-bold text-[#0b1f3a]">Headquarters</p>
                    <p class="text-slate-600">402 Trade Tower, Abdul Rehman Street, Mumbai, Maharashtra 400003</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <i data-lucide="phone" class="w-5 h-5 text-blue-600 shrink-0 mt-0.5"></i>
                <div>
                    <p class="font-bold text-[#0b1f3a]">B2B Helpline</p>
                    <p class="text-slate-600">+91 22 4890 1200 (Mon–Sat, 9 AM – 7 PM IST)</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <i data-lucide="mail" class="w-5 h-5 text-blue-600 shrink-0 mt-0.5"></i>
                <div>
                    <p class="font-bold text-[#0b1f3a]">Email Support</p>
                    <p class="text-slate-600">support@bizsupply.in</p>
                </div>
            </div>
        </div>
    </div>

    <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-xs p-6 sm:p-8">
        <h2 class="text-xl font-bold text-[#0b1f3a] mb-5">Send Us a Message</h2>
        <form action="{{ route('contact.submit') }}" method="POST" data-ajax-form data-reset-on-success="true" class="space-y-4">
            @csrf
            <div class="grid sm:grid-cols-2 gap-4">
                <x-input label="Your Name" name="name" required placeholder="Anil Verma" />
                <x-input label="Email Address" name="email" type="email" required placeholder="anil@company.in" />
                <x-input label="Phone Number" name="phone" placeholder="+91 98110 12345" />
                <x-input label="Company Name" name="company_name" placeholder="Verma Stationery Mart" />
            </div>
            <x-input label="Subject" name="subject" required placeholder="Bulk procurement / Supplier onboarding" />
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Message <span class="text-rose-500">*</span></label>
                <textarea name="message" rows="4" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-blue-600 focus:outline-none" placeholder="Tell us how we can assist your business..."></textarea>
                <p data-field-error="message" class="hidden mt-1 text-xs text-rose-600"></p>
            </div>
            <x-button type="submit" variant="navy" class="w-full sm:w-auto px-6">Submit Message</x-button>
        </form>
    </div>
</div>
@endsection
