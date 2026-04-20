<x-mail::message>
# Security Alert

Hi {{ $userName }},

We noticed a new login to your Marketplace account at **{{ $time }}**.

If this was you, you can safely ignore this email.
If this wasn't you, please reset your password immediately or contact our support team.

<x-mail::button :url="config('app.url') . '/password/reset'">
Reset Password
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
