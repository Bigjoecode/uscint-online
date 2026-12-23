@extends('layouts.base')

@section('title', 'Card Information')

@section('content')
<section class="relative py-16 lg:py-20 bg-gradient-to-br from-slate-900 via-primary-900 to-gray-900">
    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl sm:text-5xl font-bold text-white mb-4">Card Information</h1>
        <p class="text-xl text-gray-300">Review card availability, terms, fees, and eligibility before applying.</p>
    </div>
</section>

<section class="py-16 bg-white dark:bg-gray-900">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-8">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Account-Linked Cards</h2>
                <p class="text-gray-600 dark:text-gray-300">Card availability depends on account type and eligibility. Features and limits should be confirmed before activation.</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-8">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Fees and Limits</h2>
                <p class="text-gray-600 dark:text-gray-300">Fees, transaction limits, foreign-use terms, and security controls must be disclosed in the applicable card agreement.</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-8">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Protect Your Card</h2>
                <p class="text-gray-600 dark:text-gray-300">Keep credentials private, review activity regularly, and report suspected unauthorized use through the contact form.</p>
            </div>
        </div>
        <div class="mt-10 text-center">
            <a href="{{ route('contact') }}" class="inline-flex items-center px-8 py-4 bg-primary-600 hover:bg-primary-700 text-white font-bold rounded-2xl">
                Ask About Card Services
            </a>
        </div>
    </div>
</section>
@endsection
