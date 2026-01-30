<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $title;
    public $content;
    public $link;
    public $major; // ✅ เพิ่ม

    public function __construct($title, $content, $link, $major = null)
    {
        $this->title = $title;
        $this->content = $content;
        $this->link = $link;
        $this->major = $major;
    }

    public function build()
    {
        return $this->subject('📰 ข่าวใหม่จาก SCIENG NEWS: ' . $this->title)
                    ->markdown('emails.news')
                    ->with([
                        'title' => $this->title,
                        'content' => $this->content,
                        'link' => $this->link,
                        'major' => $this->major, // ✅ ส่งค่า major ไปยัง blade
                    ]);
    }
}
