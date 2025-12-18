<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class sAdminMail extends Mailable
{
    use Queueable, SerializesModels;
    
       public $data;
       public $imagePath;
    /**
     * Create a new message instance.
     */
     public function __construct($data, $imagePath) {
        $this->data = $data;
        $this->imagePath = $imagePath;
    }

    /**
     * Get the message envelope.
     */
   public function build()
    {
        return $this->view('emails.sAdminMail')
                ->with($this->data)
                ->subject("Embroidered Patches Maker Order Form")
                ->attach(storage_path('/app/public/' . $this->imagePath), [
                    'as' => 'image.' . pathinfo($this->imagePath, PATHINFO_EXTENSION),
                    'mime' => 'image/' . pathinfo($this->imagePath, PATHINFO_EXTENSION),
                ])
                ->from('info@embroideredpatchesmaker.com', 'Embroidered Patches Maker');
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
