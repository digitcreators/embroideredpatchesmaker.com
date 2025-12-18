<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Http\Requests\StoreContactRequest;
use App\Mail\ContactAdminMail;
use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;


class ContactController extends Controller
{
    public function index()
    {
    }

    public function store(StoreContactRequest $request)
    {

        // Get the reCAPTCHA response
        $recaptcha = $request->input('g-recaptcha-response');

        // Check if reCAPTCHA is not completed
        if (is_null($recaptcha)) {
            return redirect()->back()->with('error', 'Please complete the reCAPTCHA to proceed.');
        }

        // Verify the reCAPTCHA response with Google's API
        $url = "https://www.google.com/recaptcha/api/siteverify";
        $params = [
            'secret' => config('services.recaptcha.secret'),
            'response' => $recaptcha,
            'remoteip' => $request->ip(),
        ];

        $client = new \GuzzleHttp\Client();
        $response = $client->post($url, ['form_params' => $params]);
        $responseBody = json_decode($response->getBody(), true);

        // Check if reCAPTCHA verification failed
        if (!$responseBody['success']) {
            return redirect()->back()->with('error', 'reCAPTCHA verification failed. Please try again.');
        }


        $contact = Contact::create($request->all());
        
        // Send mail to user
        Mail::to($contact->email)->send(new ContactMail($contact));
        // Send mail to admin
        Mail::to(env('MAIL_FROM_ADDRESS', 'info@embroideredpatchesmaker.com'))->send(new ContactAdminMail($contact));

        return redirect()->back()->withSuccess('Thank you for showing your interest, We\'ve receive your query successfully.');
    }
}
