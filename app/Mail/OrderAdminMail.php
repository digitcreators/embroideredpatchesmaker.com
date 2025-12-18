<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Http\Request;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Order;

class OrderAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $order;
    protected $user;
    protected $attachmentsPath;


    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct( $order, $files,$user)
    {
        $this->order = $order;
        $this->user = $user;
        $this->attachmentsPath = $files;
    }


    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $email = $this->markdown('emails.order-admin')->subject('Embroidered Patches Maker Order Confirmation')->with(["order" => $this->order,'user' => $this->user]);

        foreach ($this->attachmentsPath as $filePath) {
            $email->attachFromStorage('/public/'. $filePath);
        }

        return $email;  

       
    }
}
