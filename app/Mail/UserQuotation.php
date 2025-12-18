<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserQuotation extends Mailable
{
    use Queueable, SerializesModels;
    protected $order;
    protected $user;
    protected $invoice;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->user = $data['user'];
        $this->order = $data['order'];
        $this->invoice=$data['invoice'];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $email = $this->markdown('emails.user-quotation')->subject('Embroidered Patches Maker Payment Link')->with(['user' => $this->user ,'order' => $this->order, 'invoice'=>$this->invoice]);
        // dd($email);
        return $email;

    }
}
