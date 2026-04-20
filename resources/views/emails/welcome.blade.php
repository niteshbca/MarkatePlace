<x-mail::message>
# Welcome to Marketplace, {{ $userName }}!

We're so excited to have you join our amazing local marketplace. 
You can now start buying and selling your items locally with thousands of other users.

<x-mail::button :url="config('app.url') . '/dashboard'">
Go to Dashboard
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
