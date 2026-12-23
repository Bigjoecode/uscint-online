@extends('layouts.base')

@section('title', 'Financial Assistance Information')

@section('content')
<section class="relative py-16 lg:py-20 bg-gradient-to-br from-slate-900 via-primary-900 to-gray-900">
    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl sm:text-5xl font-bold text-white mb-4">Financial Assistance Information</h1>
        <p class="text-xl text-gray-300">This website does not advertise guaranteed grants or immediate funding.</p>
    </div>
</section>

<section class="py-16 bg-white dark:bg-gray-900">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-8 lg:p-12">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Avoid Unverified Grant Offers</h2>
            <p class="text-gray-600 dark:text-gray-300 mb-4">Legitimate grants and assistance programs have published eligibility requirements, application processes, and official sources. No one should ask you to pay an upfront fee, provide a password, or send funds to receive a grant.</p>
            <p class="text-gray-600 dark:text-gray-300 mb-6">If you received a grant offer claiming to be from {{ $settings->site_name }}, verify it through the contact form before sharing personal information or making any payment.</p>
            <a href="{{ route('contact') }}" class="inline-flex items-center px-8 py-4 bg-primary-600 hover:bg-primary-700 text-white font-bold rounded-2xl">
                Verify a Grant Offer
            </a>
        </div>
    </div>
</section>
@endsection
