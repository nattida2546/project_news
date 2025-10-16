@component('mail::message')
# 📢 ข่าวใหม่จาก SCIENQ NEWS

สวัสดีค่ะ/ครับ  
@if(!empty($major))
นักศึกษาสาขา **{{ $major }}** 👋  
@else
สมาชิก SCIENQ NEWS 👋  
@endif

มีข่าวใหม่ที่น่าสนใจจากคณะวิทยาศาสตร์และวิศวกรรมศาสตร์  

---

### 🗞️ {{ $title }}

{{ $content }}

@component('mail::button', ['url' => $link])
อ่านข่าวฉบับเต็ม
@endcomponent

---

ขอบคุณที่ติดตามข่าวสารจาก  
**SCIENQ NEWS**  
คณะวิทยาศาสตร์และวิศวกรรมศาสตร์ มหาวิทยาลัยเกษตรศาสตร์
@endcomponent
