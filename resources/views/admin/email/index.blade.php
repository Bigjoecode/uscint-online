@php
if (Auth('admin')->User()->dashboard_style == 'light') {
    $text = 'dark';
    $bg = 'light';
} else {
    $text = 'light';
    $bg = 'dark';
}
@endphp
@extends('layouts.app')
@section('content')
    @include('admin.topmenu')
    @include('admin.sidebar')
    <div class="main-panel ">
        <div class="content">
            <div class="page-inner">
                <div class="mt-2 mb-4">
                    <h1 class="title1 text-{{ $text }}">Email Services &amp; History</h1>
                </div>
                <x-danger-alert />
                <x-success-alert />

                <div class="mb-5 row">
                    <div class="col-md-12">
                        <div class="card p-2 shadow ">
                            <div class="card-body">
                                <form method="post" action="{{ route('sendmailtoall') }}">
                                    @csrf
                                    <div class=" form-group">
                                        <h6 class="text-{{ $text }}">Category</h6>
                                        <select class="form-control  text-{{ $text }}" id="category"
                                            name="category">
                                            <option value="All">All Users</option>
                                            <option value="No active plans">Users without active investment plan</option>
                                            <option value="No deposit">Users without any Deposit (likely to be new users)
                                            </option>
                                            <option value="Select Users">Choose Users</option>
                                            <option value="Custom recipients">Enter email recipient(s)</option>
                                        </select>
                                    </div>
                                    <div class="form-group d-none" id="select-user-view">
                                        <h6 class="text-{{ $text }}">Select Users (<span
                                                class="text-primary font-bold" id="numofusers">0</span>)
                                        </h6>
                                        <select onChange="SelectPage(this)" name="users[]" multiple
                                            class="form-control select2  text-{{ $text }}" style="width: 100%"
                                            id="showusers"></select>
                                    </div>
                                    <div class="form-group d-none" id="custom-recipient-view">
                                        <h6 class="text-{{ $text }}">Email recipient(s)</h6>
                                        <textarea name="custom_recipients" id="custom-recipients" rows="3"
                                            class="form-control text-{{ $text }}" placeholder="name@example.com, another@example.com"></textarea>
                                        <small class="form-text text-muted">Enter up to 100 email addresses, separated by commas, semicolons, or new lines. Recipients will not see each other's addresses.</small>
                                    </div>
                                    <div class=" form-group">
                                        <h6 class="text-{{ $text }}">Greeting/Title</h6>
                                        <div class="input-group">
                                            <input type="text" aria-label="Hello" value="Hello" name="greet"
                                                class="form-control">
                                            <input type="text" aria-label="Investor" value="Investor" name="title"
                                                class="form-control">
                                        </div>
                                    </div>
                                    <div class=" form-group">
                                        <h6 class="text-{{ $text }}">Subject</h6>
                                        <input type="text" name="subject" class="form-control  text-{{ $text }}"
                                            placeholder="Subject" required>
                                    </div>
                                    <div class=" form-group">
                                        <textarea placeholder="Type your message here" class="form-control  text-{{ $text }} ckeditor" name="message"
                                            row="8" placeholder="Type your message here" required></textarea>
                                    </div>
                                    <div class=" form-group">
                                        <button type="submit" class="btn btn-secondary">
                                            <span>Send</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-4 d-flex justify-content-between align-items-center">
                    <h2 class="title1 text-{{ $text }} mb-0">Email history</h2>
                    <span class="badge badge-primary">{{ $emailLogs->total() }} records</span>
                </div>
                <div class="mb-5 shadow card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Sent</th>
                                        <th>Admin</th>
                                        <th>Type</th>
                                        <th>Recipient(s)</th>
                                        <th>Subject</th>
                                        <th>Message</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($emailLogs as $emailLog)
                                        <tr>
                                            <td>{{ optional($emailLog->created_at)->format('M d, Y h:i A') }}</td>
                                            <td>{{ optional($emailLog->admin)->firstName ?: 'Deleted admin' }}</td>
                                            <td>{{ ucfirst(str_replace('_', ' ', $emailLog->email_type)) }}</td>
                                            <td>
                                                @if ($emailLog->recipient_email)
                                                    {{ $emailLog->recipient_email }}@if ($emailLog->recipient_count > 1) <span class="text-muted">and {{ $emailLog->recipient_count - 1 }} more</span>@endif
                                                @else
                                                    {{ $emailLog->recipient_count }} recipients
                                                @endif
                                            </td>
                                            <td>{{ $emailLog->subject }}</td>
                                            <td style="min-width: 280px; max-width: 480px; white-space: pre-wrap;">{{ $emailLog->message }}</td>
                                            <td>
                                                <span class="badge badge-{{ $emailLog->status === 'sent' ? 'success' : 'danger' }}">
                                                    {{ ucfirst($emailLog->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <form method="POST" action="{{ route('admin.email.history.delete', $emailLog->id) }}"
                                                    onsubmit="return confirm('Delete this email history entry? This will not recall the email.');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-4">No admin emails have been sent yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">{{ $emailLogs->links() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        var category = document.querySelector("#category")
        var selectUsersView = document.querySelector("#select-user-view")
        var customRecipientView = document.querySelector("#custom-recipient-view")

        function updateRecipientFields() {
            selectUsersView.classList.toggle("d-none", category.value !== "Select Users")
            customRecipientView.classList.toggle("d-none", category.value !== "Custom recipients")
        }

        updateRecipientFields()

        $('.select2').select2();

        function SelectPage(elem) {
            var options = elem.options
            var count = 0
            for (var i = 0; i < options.length; i++) {
                if (options[i].selected) count++;
            }
            document.querySelector("#numofusers").textContent = count;
        }


        category.addEventListener('change', function() {
            updateRecipientFields()
            if (category.value == "Select Users") {
                var users = document.querySelector('#showusers')
                if (users.options.length > 0) return
                fetch("{{ route('fetchusers') }}")
                    .then(response => response.json())
                    .then(data => {
                        data.data.forEach(element => {
                            var usersopt = document.createElement('option');
                            usersopt.value = element.id;
                            usersopt.innerHTML = element.name;
                            users.appendChild(usersopt);
                        });
                    });

            }
        })
    </script>
@endsection
@section('scripts')
    @parent
    <script src="https://cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.ckeditor').ckeditor();
        });
    </script>
@endsection
