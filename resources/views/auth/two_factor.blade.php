@extends('layouts.guest2')

@section('title', 'Admin Two-Factor Authentication')
@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50/60 dark:bg-gray-900/60 px-4 py-10">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-primary-600/10 text-primary-600 dark:text-primary-400 mb-4">
                <i class="fas fa-shield-alt text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Admin Verification</h1>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                Enter the verification code sent to your admin email address to continue.
            </p>
        </div>

        @if (session('message'))
            <div class="mb-4 rounded-xl border border-red-200/70 bg-red-50/90 px-4 py-3 text-sm text-red-700 dark:border-red-800/60 dark:bg-red-900/30 dark:text-red-300">
                {{ session('message') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-red-200/70 bg-red-50/90 px-4 py-3 text-sm text-red-700 dark:border-red-800/60 dark:bg-red-900/30 dark:text-red-300">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="rounded-2xl border border-gray-200/70 bg-white/95 shadow-xl backdrop-blur dark:border-gray-700/60 dark:bg-gray-800/95">
            <div class="px-6 py-6">
                <form method="POST" action="{{ route('twofalogin') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="twofa" class="mb-2 block text-sm font-semibold text-gray-700 dark:text-gray-300">Verification Code</label>
                        <input
                            id="twofa"
                            type="text"
                            name="twofa"
                            inputmode="numeric"
                            autocomplete="one-time-code"
                            value="{{ old('twofa') }}"
                            placeholder="Enter 2FA code"
                            class="w-full rounded-xl border border-gray-300/70 bg-gray-50/80 px-4 py-3 text-base text-gray-900 outline-none transition focus:border-primary-500 focus:ring-2 focus:ring-primary-500/30 dark:border-gray-600/70 dark:bg-gray-700/70 dark:text-white"
                            required
                        >
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-gradient-to-r from-primary-600 to-primary-700 px-4 py-3 text-sm font-semibold text-white shadow-lg transition hover:from-primary-700 hover:to-primary-800"
                    >
                        Verify And Continue
                    </button>
                </form>

                <div class="mt-5 text-center text-xs text-gray-500 dark:text-gray-400">
                    If you did not receive the code, return to the login page and sign in again to generate a fresh one.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
