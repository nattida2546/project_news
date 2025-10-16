<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewsUpdateMail extends Mailable
{
    use Queueable, SerializesModels;

    public $title;
    public $message;
    public $link;

    public function __construct($title, $message, $link)
    {
        $this->title = $title;
        $this->message = $message;
        $this->link = $link;
    }

    public function build()
    {
        return $this->subject('📢 ข่าวใหม่จาก SCIENQ NEWS')
                    ->markdown('emails.news_update');
    }
}
