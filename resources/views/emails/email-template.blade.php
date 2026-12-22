<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="x-apple-disable-message-reformatting">
    <title>{{ $__env->yieldContent('title', 'Email Notification') }}</title>
    <style>
        body { margin: 0 !important; padding: 0 !important; background: #edf2f8; color: #172b4d; font-family: Arial, Helvetica, sans-serif; }
        table { border-collapse: collapse; }
        img { border: 0; display: block; }
        @media only screen and (max-width: 620px) {
            .email-shell { width: 100% !important; }
            .email-pad { padding-left: 22px !important; padding-right: 22px !important; }
            .email-title { font-size: 28px !important; line-height: 35px !important; }
        }
    </style>
</head>
<body style="margin:0; padding:0; background-color:#edf2f8; color:#172b4d; font-family:Arial,Helvetica,sans-serif;">
    <div style="display:none!important; visibility:hidden; opacity:0; color:transparent; height:0; width:0; overflow:hidden; mso-hide:all;">
        @yield('title', 'A message from ' . config('app.name'))
    </div>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#edf2f8" style="width:100%; background-color:#edf2f8;">
        <tr>
            <td align="center" style="padding:30px 12px;">
                <table role="presentation" class="email-shell" width="600" cellpadding="0" cellspacing="0" border="0" bgcolor="#ffffff" style="width:100%; max-width:600px; background-color:#ffffff; border:1px solid #dfe7f1; border-radius:16px; overflow:hidden;">
                    <tr>
                        <td height="5" bgcolor="#eab544" style="height:5px; line-height:5px; font-size:1px; background-color:#eab544;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td class="email-pad" bgcolor="#071b3e" style="padding:24px 34px; background-color:#071b3e;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td width="48" valign="middle" style="width:48px;">
                                        <table role="presentation" width="38" height="38" cellpadding="0" cellspacing="0" border="0" bgcolor="#1469df" style="width:38px; height:38px; background-color:#1469df; border-radius:11px;">
                                            <tr><td align="center" valign="middle" style="color:#ffffff; font-size:25px; line-height:38px; font-weight:bold;">U</td></tr>
                                        </table>
                                    </td>
                                    <td valign="middle" style="padding-left:9px;">
                                        <div style="color:#ffffff; font-size:21px; line-height:25px; font-weight:700; letter-spacing:.3px;">{{ $__env->yieldContent('company_name', config('app.name')) }}</div>
                                    </td>
                                    <td align="right" valign="middle" style="padding-left:10px; color:#e8c36e; font-size:12px; line-height:18px; letter-spacing:.2px;">Secure. Reliable. Always.</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td class="email-pad" style="padding:38px 38px 34px; background-color:#ffffff;">
                            <div style="width:48px; height:4px; background-color:#1469df; font-size:1px; line-height:4px;">&nbsp;</div>
                            <h1 class="email-title" style="margin:19px 0 22px; color:#0b2148; font-size:32px; line-height:40px; font-weight:700; letter-spacing:-.4px;">{{ $__env->yieldContent('title', 'Email Notification') }}</h1>
                            @hasSection('greeting')
                                <h2 style="margin:0 0 16px; color:#19335d; font-size:18px; line-height:26px; font-weight:600;">{{ $__env->yieldContent('greeting') }}</h2>
                            @endif
                            <div style="color:#394d6a; font-size:16px; line-height:1.75;">
                                @yield('content')
                            </div>
                            @yield('additional_content')
                            @hasSection('help_text')
                                <div style="margin-top:26px; padding-top:18px; border-top:1px solid #e6ebf2; color:#66758c; font-size:14px; line-height:1.6;">
                                    @yield('help_text')
                                </div>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td bgcolor="#071b3e" style="padding:0; background-color:#071b3e;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td height="3" bgcolor="#1469df" style="height:3px; line-height:3px; font-size:1px; background-color:#1469df;">&nbsp;</td>
                                </tr>
                                <tr>
                                    <td align="center" style="padding:22px 24px 8px; color:#ffffff; font-size:16px; line-height:22px; font-weight:700; letter-spacing:.2px;">{{ $__env->yieldContent('company_name', config('app.name')) }}</td>
                                </tr>
                                <tr>
                                    <td align="center" style="padding:0 24px 15px; color:#e8c36e; font-size:13px; line-height:20px; font-style:italic;">{{ $__env->yieldContent('footer', 'Banking. Beyond Limits.') }}</td>
                                </tr>
                                <tr>
                                    <td align="center" style="padding:12px 24px 20px; border-top:1px solid #20375b; color:#c4d0e1; font-size:11px; line-height:17px;">&copy; {{ date('Y') }} {{ $__env->yieldContent('company_name', config('app.name')) }} &nbsp;|&nbsp; Bank Smarter. Bank Securely.</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
