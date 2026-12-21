AB Gaming support chat access

Hello {{ $chatEmail->display_name ?: 'there' }},

Your AB Gaming support chat code is: {{ $chatEmail->chat_code }}

Open support chat directly:
{{ $chatAccessUrl }}

This code is linked to {{ $chatEmail->email }}.
The code and link expire in 7 days.

If you did not request support from AB Gaming, you can safely ignore this email.

Unsubscribe from AB Gaming chat emails:
{{ $unsubscribeUrl }}

Privacy Policy: {{ route('privacy.policy') }}
Terms & Conditions: {{ route('terms.conditions') }}

AB Gaming Support
