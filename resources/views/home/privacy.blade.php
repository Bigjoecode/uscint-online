@extends('layouts.base')

@section('title', 'Privacy Policy')

@section('content')
<section class="relative py-16 lg:py-20 bg-gradient-to-br from-slate-900 via-primary-900 to-gray-900">
    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl sm:text-5xl font-bold text-white mb-4">Privacy Policy</h1>
        <p class="text-xl text-gray-300">How {{ $settings->site_name }} handles information submitted through this website.</p>
    </div>
</section>

<section class="py-16 bg-white dark:bg-gray-900">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 lg:p-12 prose prose-lg dark:prose-invert max-w-none">
            <h2>Information We Collect</h2>
            <p>We may collect information that you provide when you register, sign in, complete a form, submit a support request, or use an account feature. This can include your name, contact details, account information, identity information requested for verification, and messages you send to us.</p>
            <p>We may also collect technical information such as IP address, browser or device type, timestamps, and website activity needed to operate and protect the service.</p>

            <h2>How Information Is Used</h2>
            <p>Information is used to operate the website, provide requested services, verify account details where required, respond to inquiries, maintain records, prevent misuse or fraud, and comply with applicable law.</p>

            <h2>Information Sharing</h2>
            <p>We do not sell personal information. Information may be shared with service providers that help operate the website, with authorities when required by law, or where needed to protect users, the service, or legal rights. Any sharing should be limited to what is necessary for the stated purpose.</p>

            <h2>Data Security and Retention</h2>
            <p>We use reasonable administrative and technical safeguards appropriate to the information handled. No internet service can guarantee absolute security. Information is retained only as long as needed for the purposes described, applicable legal obligations, or legitimate recordkeeping requirements.</p>

            <h2>Cookies and Similar Technologies</h2>
            <p>The website may use essential cookies or local storage to maintain sessions, preferences, and security. Optional tracking should only be used where clearly disclosed and permitted.</p>

            <h2>Your Choices</h2>
            <p>You may request access, correction, or deletion of information where applicable, subject to legal and account-record requirements. You may also contact us about privacy concerns or objections to processing.</p>

            <h2>Contact</h2>
            <p>For privacy questions or requests, use the contact form or write to:</p>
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
