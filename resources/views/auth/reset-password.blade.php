@extends('layouts.app')

@section('title', 'Set New Password – BizSupply')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <h1 class="text-xl font-extrabold text-[#0b1f3a] mb-4">Set New Password</h1>

        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <x-input label="Email Address" name="email" type="email" :value="$email" required />
            <x-input label="New Password" name="password" type="password" required />
            <x-input label="Confirm Password" name="password_confirmation" type="password" required />
            <x-button type="submit" variant="navy" class="w-full">Update Password</x-button>
        </form>
    </div>
</div>
@endsection
