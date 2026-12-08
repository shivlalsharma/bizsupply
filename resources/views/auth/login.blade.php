@extends('layouts.app')

@section('title', 'Sign In – BizSupply')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="text-center mb-6">
            <div class="w-12 h-12 rounded-2xl bg-[#0b1f3a] text-white flex items-center justify-center mx-auto mb-3 shadow-sm">
                <i data-lucide="lock" class="w-6 h-6"></i>
            </div>
            <h1 class="text-2xl font-extrabold text-[#0b1f3a]">Sign in to BizSupply</h1>
            <p class="text-sm text-slate-500 mt-1">Access your wholesale buyer, supplier, or admin portal</p>
        </div>

        <form action="{{ route('login') }}" method="POST" data-ajax-form class="space-y-4">
            @csrf
            <x-input label="Business Email" name="email" type="email" required placeholder="buyer@retailmart.in" />
            <x-input label="Password" name="password" type="password" required placeholder="Enter your password" />

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                    Remember me
                </label>
                <a href="{{ route('password.request') }}" class="font-semibold text-blue-600 hover:underline">Forgot password?</a>
            </div>

            <x-button type="submit" variant="navy" class="w-full py-2.5">
                Sign In
            </x-button>
        </form>

        <p class="text-center text-sm text-slate-600 mt-6">
            New to BizSupply?
            <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:underline">Register your business</a>
        </p>

        <div class="mt-6 pt-5 border-t border-slate-200 bg-slate-50 -mx-6 -mb-6 sm:-mx-8 sm:-mb-8 px-6 sm:px-8 py-4 rounded-b-2xl">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Demo Accounts (Password: password)</p>
            <div class="grid grid-cols-1 gap-1.5 text-xs text-slate-600">
                <div><span class="font-semibold text-[#0b1f3a]">Admin:</span> admin@bizsupply.in</div>
                <div><span class="font-semibold text-[#0b1f3a]">Supplier:</span> sales@navneetpaper.in</div>
                <div><span class="font-semibold text-[#0b1f3a]">Buyer:</span> procurement@vidyabooks.in</div>
            </div>
        </div>
    </div>
</div>
@endsection
