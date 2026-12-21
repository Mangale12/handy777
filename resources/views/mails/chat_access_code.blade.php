<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your AB Gaming support chat access code</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f7fb;color:#172033;font-family:Arial,Helvetica,sans-serif;line-height:1.6;">
    <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="padding:32px 12px;background-color:#f4f7fb;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="max-width:560px;background-color:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;">
                    <!-- Header -->
                    <tr>
                        <td style="padding:28px 32px;text-align:center;background-color:#0f172a;color:#ffffff;">
                            <h1 style="margin:0;font-size:22px;font-weight:700;letter-spacing:0.3px;">AB Gaming Support</h1>
                            <p style="margin:6px 0 0;font-size:14px;color:#cbd5e1;">Support chat access details</p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin-top:0;font-size:15px;">Hello {{ $chatEmail->display_name ?: 'there' }},</p>

                            <p style="font-size:15px;color:#334155;">
                                You requested access to your AB Gaming support chat. Please use the verification code below to confirm your account and continue your conversation with our support team.
                            </p>

                            <!-- Code Box -->
                            <p style="margin:24px 0;text-align:center;">
                                <span style="display:inline-block;padding:14px 28px;border:1px solid #bfdbfe;border-radius:8px;color:#0f172a;background-color:#eff6ff;font-size:24px;font-weight:700;letter-spacing:4px;">
                                    {{ $chatEmail->chat_code }}
                                </span>
                            </p>

                            <!-- CTA Button -->
                            <p style="margin:24px 0;text-align:center;">
                                <a href="{{ $chatAccessUrl }}" style="display:inline-block;padding:12px 24px;border-radius:8px;color:#ffffff;background-color:#246bfe;text-decoration:none;font-size:15px;font-weight:700;">
                                    Open Support Chat
                                </a>
                            </p>

                            <!-- Fallback Plain Link -->
                            <p style="margin:18px 0;font-size:13px;color:#475569;">
                                If the button above does not work, copy and paste this link into your browser:
                                <br>
                                <a href="{{ $chatAccessUrl }}" style="color:#246bfe;word-break:break-all;">{{ $chatAccessUrl }}</a>
                            </p>

                            <hr style="border:none;border-top:1px solid #e5e7eb;margin:24px 0;">

                            <!-- Account & Security Note -->
                            <p style="margin:0 0 10px;color:#475569;font-size:13px;">
                                <strong>Account:</strong> {{ $chatEmail->email }}<br>
                                <strong>Expires:</strong> 7 days from when this email was sent
                            </p>
                            <p style="margin:0 0 10px;color:#64748b;font-size:13px;">
                                For your security, please do not share this code or link with anyone. If you did not contact AB Gaming support, you can safely ignore this message and no changes will be made.
                            </p>
                            <p style="margin:0;color:#64748b;font-size:13px;">
                                Thanks,<br>
                                <strong>The AB Gaming Support Team</strong>
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding:20px 32px;text-align:center;border-top:1px solid #e5e7eb;background-color:#f8fafc;color:#64748b;font-size:12px;line-height:1.6;">
                            <div>&copy; {{ date('Y') }} AB Gaming. All rights reserved.</div>
                            <div style="margin-top:4px;">
                                <a href="{{ route('privacy.policy') }}" style="color:#246bfe;text-decoration:none;">Privacy Policy</a>
                                <span style="padding:0 6px;">&middot;</span>
                                <a href="{{ route('terms.conditions') }}" style="color:#246bfe;text-decoration:none;">Terms &amp; Conditions</a>
                                <span style="padding:0 6px;">&middot;</span>
                                <a href="{{ $unsubscribeUrl }}" style="color:#64748b;text-decoration:underline;">Unsubscribe</a>
                            </div>
                            <div style="margin-top:8px;">
                                You received this service email because you requested or used AB Gaming support.
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
