<?php
if (Auth('admin')->User()->dashboard_style == 'light') {
    $text = 'dark';
} else {
    $text = 'light';
}
?>
@extends('layouts.app')
@section('content')
    @php
        $successfulStatuses = ['Pending', 'Processed', 'Completed'];
    @endphp
    @include('admin.topmenu')
    @include('admin.sidebar')
    <div class="main-panel">
        <div class="content ">
            <div class="page-inner">
                <div class="mt-2 mb-4">
                    <h1 class="title1 ">Manage clients withdrawals</h1>
                </div>
                <x-danger-alert />
                <x-success-alert />
                <div class="mb-5 row">
                    <div class="col card p-3 shadow ">
                        <div class="bs-example widget-shadow table-responsive" data-example-id="hoverable-table">
                            <span style="margin:3px;">
                                <table id="ShipTable" class="table table-hover ">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Account Holder</th>
                                            <th>Amount </th>
                                            <th>Description</th>
                                            <th>Type</th>
                                            <th>Beneficiary</th>
                                            <th>Status</th>
                                            <th>Date created</th>
                                            <th>Option</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($withdrawals as $deposit)
                                            <tr>
                                                <th scope="row">{{ $deposit->id }}</th>
                                                <td>{{ $deposit->duser->name }}</td>
                                                <td>{{ $settings->currency }}{{ number_format($deposit->amount) }}</td>
                                                <td>{{ $deposit->Description }}</td>
                                                <td>{{ $deposit->payment_mode }}</td>
                                                <td>
                                                    @if($deposit->payment_mode == 'International Wire Transfer')
                                                        {{ $deposit->accountname ?? 'N/A' }}
                                                    @elseif($deposit->payment_mode == 'Cryptocurrency')
                                                        {{ $deposit->crypto_currency ?? 'N/A' }} Wallet
                                                    @elseif($deposit->payment_mode == 'PayPal')
                                                        {{ $deposit->paypal_email ?? 'N/A' }}
                                                    @elseif($deposit->payment_mode == 'Wise Transfer')
                                                        {{ $deposit->wise_fullname ?? 'N/A' }}
                                                    @elseif($deposit->payment_mode == 'Skrill')
                                                        {{ $deposit->skrill_fullname ?? 'N/A' }}
                                                    @elseif($deposit->payment_mode == 'Venmo')
                                                        {{ $deposit->venmo_username ?? 'N/A' }}
                                                    @elseif($deposit->payment_mode == 'Zelle')
                                                        {{ $deposit->zelle_name ?? 'N/A' }}
                                                    @elseif($deposit->payment_mode == 'Cash App')
                                                        {{ $deposit->cash_app_tag ?? 'N/A' }}
                                                    @elseif($deposit->payment_mode == 'Revolut')
                                                        {{ $deposit->revolut_fullname ?? 'N/A' }}
                                                    @elseif($deposit->payment_mode == 'Alipay')
                                                        {{ $deposit->alipay_fullname ?? 'N/A' }}
                                                    @elseif($deposit->payment_mode == 'WeChat Pay')
                                                        {{ $deposit->wechat_name ?? 'N/A' }}
                                                    @else
                                                        {{ $deposit->accountname ?? 'N/A' }}
                                                    @endif
                                                </td>
                                                <td>
                                                    @if (in_array($deposit->status, $successfulStatuses))
                                                        <span class="badge badge-success">Successful</span>
                                                    @elseif($deposit->status == 'On-hold')
                                                        <span class="badge badge-warning">{{ $deposit->status }}</span>
                                                    @else
                                                    <span class="badge badge-danger">{{ $deposit->status }}</span>
                                                    @endif
                                                </td>
                                                <td>{{ \Carbon\Carbon::parse($deposit->created_at)->toDayDateTimeString() }}
                                                </td>
                                                <td>
                                                    <a href="{{ route('processwithdraw', $deposit->id) }}"
                                                        class="m-1 btn btn-info btn-sm"><i class="fa fa-eye"></i> View</a>
                                                    <a href="{{ route('delwithdrawal', $deposit->id) }}"
                                                        class="m-1 btn btn-danger btn-sm"
                                                        onclick="return confirm('Delete this transfer record? This cannot be undone.');"><i class="fa fa-trash"></i> Delete</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
