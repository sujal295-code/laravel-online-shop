@component('mail::message')
# Welcome {{ $user->name }}

Thank you for registering at our website.

We are excited to have you onboard!

@component('mail::button', ['url' => url('/')])
Visit Website
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
