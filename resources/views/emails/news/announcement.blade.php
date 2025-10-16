@component('mail::message')
# 📢 {{ $news->title }}

{!! Str::limit(strip_tags($news->content), 300) !!}

@component('mail::button', ['url' => route('public.news.show', $news->id)])
อ่านข่าวเต็ม
@endcomponent

วันที่เผยแพร่: {{ $news->created_at->format('d/m/Y') }}

ขอบคุณที่ติดตาม,<br>
{{ config('app.name') }}
@endcomponent
