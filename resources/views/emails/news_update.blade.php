@component('mail::message')
# {{ $title }}

{{ $message }}

@component('mail::button', ['url' => $link])
ดูรายละเอียดข่าว
@endcomponent

ขอบคุณที่ติดตามข่าวสาร,<br>
{{ config('app.name') }}
@endcomponent
