<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AnnouncementMail extends Mailable
{
    use Queueable, SerializesModels;

    public $title;
    public $messageBody;

    public function __construct($title, $messageBody)
    {
        $this->title = $title;
        $this->messageBody = $messageBody;
    }

    public function build()
    {
        return $this->subject($this->title)
                    ->view('products.product-mail')
                    ->with([
                        'product' => null,
                        'announcement' => true,
                        'messageBody' => $this->messageBody,
                        'title' => $this->title,
                    ]);
    }
}
