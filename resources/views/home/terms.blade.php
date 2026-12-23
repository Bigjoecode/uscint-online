@extends('layouts.base')

@section('title', 'Terms of Service')

@section('content')
<section class="relative py-16 lg:py-20 bg-gradient-to-br from-slate-900 via-primary-900 to-gray-900">
    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl sm:text-5xl font-bold text-white mb-4">Terms of Service</h1>
        <p class="text-xl text-gray-300">Terms governing use of the {{ $settings->site_name }} website and account services.</p>
    </div>
</section>

<section class="py-16 bg-white dark:bg-gray-900">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 lg:p-12 prose prose-lg dark:prose-invert max-w-none">
            <h2>1. Acceptance</h2>
            <p>By accessing this website or using an account feature, you agree to these terms and to any additional terms displayed for a specific service. If you do not agree, do not use the service.</p>

            <h2>2. Eligibility and Accurate Information</h2>
            <p>You must be legally able to enter into an agreement and provide accurate, current information. You must not impersonate another person or use the service for unlawful purposes.</p>

            <h2>3. Account Security</h2>
            <p>You are responsible for protecting your credentials and for activity performed through your account. Notify us promptly through the contact form if you suspect unauthorized access or a security concern.</p>

            <h2>4. Use of the Service</h2>
            <p>You must not interfere with the website, attempt unauthorized access, introduce malicious code, bypass security controls, or use automated tools in a manner that disrupts the service.</p>

            <h2>5. Fees and Transactions</h2>
            <p>Any fee, transaction limit, processing condition, or eligibility requirement must be disclosed before the relevant action is completed. You are responsible for reviewing and confirming transaction details.</p>

            <h2>6. Availability and Changes</h2>
            <p>Services may be unavailable for maintenance, security, technical, or operational reasons. Features may change, be suspended, or be discontinued where necessary. We will publish material terms changes on this page when practicable.</p>

            <h2>7. Third-Party Services</h2>
            <p>Some functions may rely on third-party providers. Their terms and privacy practices may apply. We do not control third-party websites or services and are not responsible for their content or conduct.</p>

            <h2>8. Liability</h2>
            <p>To the fullest extent permitted by law, the service is provided without guarantees of uninterrupted availability or error-free operation. Nothing in these terms limits rights or liabilities that cannot legally be excluded.</p>

            <h2>9. Governing Law</h2>
            <p>These terms are governed by applicable law in the jurisdiction where the service is operated, subject to mandatory consumer protections that cannot be waived.</p>

            <h2>10. Contact</h2>
            <p>For questions about these terms, use the contact form or write to:</p>
            <address class="not-italic">
                {{ $settings->site_name }}<br>
                Esplanade de Pont-Rouge 9A<br>
                1212 Grand-Lancy (Geneva), Switzerland
            </address>

            <p class="text-sm text-gray-600 dark:text-gray-400">Last updated: {{ date('F j, Y') }}</p>
        </div>
    </div>
</section>
@endsection
