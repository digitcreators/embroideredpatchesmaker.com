<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminMail extends Mailable
{
    use Queueable, SerializesModels;
    
        protected $order;
        protected $user;
        protected $invoice;
    /**
     * Create a new message instance.
     */
     public function __construct($data) {
        $this->user = $data['user'];
        $this->order = $data['order'];
        $this->invoice=$data['invoice'];
    }

    /**
     * Get the message envelope.
     */
   public function build()
    {
        $email = $this->markdown('emails.user-quotation')->subject('Quotation For The Query')->with(['user' => $this->user ,'order' => $this->order, 'invoice'=>$this->invoice]);
        // dd($email);
        return $email;
    }

}
