<?php
if (Auth('admin')->User()->dashboard_style == 'light') {
    $text = 'dark';
} else {
    $text = 'light';
}
?>
@extends('layouts.app')
@section('content')
    @include('admin.topmenu')
    @include('admin.sidebar')
    <div class="main-panel">
        <div class="content">
            <div class="page-inner">
                <div class="mt-2 mb-4 d-flex justify-content-between align-items-center">
                    <h1 class="title1">Admin Activity Logs</h1>
                    <span class="badge badge-primary">{{ $logs->total() }} entries</span>
                </div>
                <x-danger-alert />
                <x-success-alert />

                <div class="shadow card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>When</th>
                                        <th>Admin</th>
                                        <th>Action</th>
                                        <th>Description</th>
                                        <th>Target</th>
                                        <th>Route</th>
                                        <th>IP</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($logs as $log)
                                        <tr>
                                            <td>{{ optional($log->created_at)->format('M d, Y h:i A') }}</td>
                                            <td>{{ optional($log->admin)->firstName }} {{ optional($log->admin)->lastName }}</td>
                                            <td><code>{{ $log->action }}</code></td>
                                            <td>{{ $log->description }}</td>
                                            <td>
                                                @if ($log->target_type || $log->target_id)
                                                    <div>{{ class_basename($log->target_type) ?: 'Record' }}</div>
                                                    <small class="text-muted">#{{ $log->target_id }}</small>
                                                @else
                                                    <span class="text-muted">System</span>
                                                @endif
                                            </td>
                                            <td>{{ $log->route_name ?: '-' }}</td>
                                            <td>{{ $log->ip_address ?: '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">No admin activity has been logged yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $logs->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
