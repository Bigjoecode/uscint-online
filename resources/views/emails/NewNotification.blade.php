@extends('emails.email-template')

@section('title', isset($subject) && $subject !== '' ? $subject : 'A message from ' . config('app.name'))
@section('company_name', config('app.name'))

@section('content')
@if ($attachment != null)
    <img src="{{ $message->embed(asset('storage/'. $attachment)) }}" alt="" style="max-width:100%; height:auto; margin:0 0 20px; border-radius:12px;">
@endif

{!! $body !!}

@if ($url)
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:24px 0 8px;">
        <tr>
            <td align="center" bgcolor="#103e91" style="background-color:#103e91; border-radius:10px;">
                <a href="{{ $url }}" style="display:inline-block; padding:14px 24px; color:#ffffff; font-size:15px; line-height:20px; font-weight:bold; text-decoration:none;">View Account&nbsp;&nbsp;&#8250;</a>
            </td>
        </tr>
    </table>
@endif

@endsection

@section('footer')
Banking. Beyond Limits.
@endsection
