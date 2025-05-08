@component('mail::message')
# Event Pre-Registration

Hello {{ $visitor->name }},
Thank you for registering for the event.

Scan the QR code below at the check-in counter:

<img src="data:image/png;base64,{{ $qrCodeBase64 }}" alt="QR Code" width="200">

Or click the button below to check in manually:

@component('mail::button', ['url' => $checkinUrl])
Check-in Now
@endcomponent

Thanks,
{{ config('app.name') }}
@endcomponent
