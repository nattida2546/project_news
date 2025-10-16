<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\News;

class NewsAnnouncementMail extends Mailable
{
    use Queueable, SerializesModels;

    public $news;

    /**
     * สร้างอินสแตนซ์ใหม่ของเมล
     */
    public function __construct(News $news)
    {
        $this->news = $news;
    }

    /**
     * สร้างอีเมล
     */
    public function build()
    {
        return $this->subject('📢 ข่าวใหม่จากฝ่ายวิชาการ: ' . $this->news->title)
                    ->markdown('emails.news.announcement');
    }
}
