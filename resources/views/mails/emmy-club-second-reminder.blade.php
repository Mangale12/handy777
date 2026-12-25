<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AB/ Emmy Club has moved</title>
</head>
<body style="margin:0; padding:0; background:#000000; font-family:Arial,Helvetica,sans-serif; color:#ffffff;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#000000; padding:0;">
    <tr>
        <td align="center">
            <table role="presentation" width="640" cellpadding="0" cellspacing="0" style="width:100%; max-width:640px; background:#050505; overflow:hidden;">
                <tr>
                    <td style="background:#000000; text-align:center;">
                        <img src="{{ $updateImageUrl }}" alt="Important AB Gaming support update" width="640" style="display:block; width:100%; max-width:640px; height:auto; border:0;">
                    </td>
                </tr>
                <tr>
                    <td style="padding:30px; background:#050505; color:#ffffff; font-size:15px; line-height:1.65;">
                        <p style="margin-top:0;">Hi <strong style="color:#facc15;">{{ $customerName }}</strong>,</p>

                        <p>This is a friendly second reminder: the AB/Emmy Club pages have been suspended, and we haven't heard from you yet.</p>

                        <p>Please find us on Telegram or WhatsApp so you don't miss any updates:</p>

                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#111111; border:1px solid #333333; border-radius:8px;">
                            <tr>
                                <td style="padding:18px;">
                                    <p style="margin:0 0 10px;"><strong style="color:#facc15;">📲 Telegram:</strong> <a href="{{ $telegramUrl }}" style="color:#22c55e;">{{ $telegramHandle }}</a></p>
                                    <p style="margin:0;"><strong style="color:#facc15;">💬 WhatsApp:</strong> <a href="{{ $whatsappUrl }}" style="color:#22c55e;">{{ $whatsapp }}</a></p>
                                </td>
                            </tr>
                        </table>

                        <p style="margin-bottom:8px; color:#ff3b30;">🎁 <strong>Don't forget:</strong> the first 100 customers who message us will receive an exclusive 30% bonus, and spots are filling up.</p>

                        <p style="text-align:center; margin:24px 0;">
                            <a href="{{ $whatsappUrl }}" style="display:inline-block; background:#16a34a; color:#ffffff; padding:12px 22px; border-radius:6px; text-decoration:none; font-weight:bold;">Message us on WhatsApp</a>
                        </p>

                        <p>We'd love to have you with us, so message us today!</p>

                        <p style="margin-bottom:0;">Thank you,<br><strong>Emmy Club Support Team ❤️</strong></p>
                    </td>
                </tr>
                <tr>
                    <td style="background:#000000; color:#22c55e; padding:18px 30px; text-align:center; font-size:12px; line-height:1.6;">
                        Website: <a href="{{ $websiteUrl }}" style="color:#22c55e;">{{ $websiteUrl }}</a><br>
                        AB GAMING TEAM
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
