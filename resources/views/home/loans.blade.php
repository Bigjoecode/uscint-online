@extends('layouts.base')

@section('title', 'Loan Information')

@section('content')
<section class="relative py-16 lg:py-20 bg-gradient-to-br from-slate-900 via-primary-900 to-gray-900">
    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl sm:text-5xl font-bold text-white mb-4">Loan Information</h1>
        <p class="text-xl text-gray-300">Understand eligibility, repayment obligations, fees, and risks before requesting credit.</p>
    </div>
</section>

<section class="py-16 bg-white dark:bg-gray-900">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-8">
            <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-8">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Terms Must Be Reviewed</h2>
                <p class="text-gray-600 dark:text-gray-300">Interest rates, fees, repayment schedules, collateral requirements, and approval conditions vary and must be disclosed before an agreement is signed.</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-8">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Borrow Responsibly</h2>
                <p class="text-gray-600 dark:text-gray-300">Consider your ability to repay, review total costs, and seek independent financial advice where appropriate.</p>
            </div>
        </div>
        <div class="mt-10 text-center">
            <a href="{{ route('contact') }}" class="inline-flex items-center px-8 py-4 bg-primary-600 hover:bg-primary-700 text-white font-bold rounded-2xl">
                Ask About Loan Information
            </a>
        </div>
    </div>
</section>
@endsection
