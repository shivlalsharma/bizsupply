@extends('layouts.app')

@section('title', 'Forgot Password – BizSupply')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <h1 class="text-xl font-extrabold text-[#0b1f3a]">Reset Your Password</h1>
        <p class="text-sm text-slate-500 mt-1 mb-5">Enter your registered business email to receive a password reset link.</p>

        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
            @csrf
            <x-input label="Email Address" name="email" type="email" required placeholder="you@company.in" />
            <x-button type="submit" variant="navy" class="w-full">Send Password Reset Link</x-button>
        </form>

        <div class="mt-5 text-center">
            <a href="{{ route('login') }}" class="text-sm font-semibold text-blue-600 hover:underline">Back to Sign In</a>
        </div>
    </div>
</div>
@endsection
