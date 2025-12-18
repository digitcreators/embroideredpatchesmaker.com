<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Invoice;
use App\Models\Service;
use App\Models\User;
use App\Models\File;
use App\Mail\AdminMail;
use App\Mail\UserMail;
use App\Mail\sAdminMail;
use App\Mail\sUserMail;
use App\Mail\UserCreateOrderMail;
use App\Mail\OrderAdminMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;


class OrderController extends Controller
{
    public function order_submit(Request $request)
    {
        //  dd($request->all());
        // Get the reCAPTCHA response from the request
        $recaptcha = $request->input('g-recaptcha-response');
    
        // Check if the reCAPTCHA response is null
        if (is_null($recaptcha)) {
            return redirect()->back()->with('error', 'Please complete the reCAPTCHA to proceed.');
        }
    
        // Verify the reCAPTCHA response with Google's API
        $url = "https://www.google.com/recaptcha/api/siteverify";
        $params = [
            'secret' => config('services.recaptcha.secret'),
            'response' => $recaptcha,
            'remoteip' => $request->ip()
        ];
        
        $client = new \GuzzleHttp\Client();
        $response = $client->post($url, ['form_params' => $params]);
        $responseBody = json_decode($response->getBody(), true);
    
        // Check if the reCAPTCHA verification was successful
        if (!$responseBody['success']) {
            return redirect()->back()->with('error', 'reCAPTCHA verification failed. Please try again.');
        }
        // dd($request->quantity);
        $user = User::where(['email' => $request->email])->first();
        $password = Str::random(8);
        // flag to check user is created default false 
        $flag = false;

        if (!$user) {
           
            $flag = true;
            $user = User::create(
                [
                    'name'      => request('name'),
                    'email'    =>  request('email'),
                    'phone'     => request('phone'),
                    'password'  => Hash::make($password),
                ],
            );

            $user->roles()->sync(2);
        }
        $request->merge(['user_id' => $user->id]);
       

        $order = Order::create($request->all());
        // dd($order);
        
        // Validating Multiple Files
        if ($request->hasfile('file')) {
            $fileSize = 0;
            $fileQty = 0;
            foreach ($request->file('file') as $file) {
                $fileSize += $file->getSize();
                $fileQty = $fileQty + 1;
            }

            if ($fileQty > 10) {
                $request->session()->flash('message', 'file quantity exceeded the limit.');
                return redirect()->route('get-quote');
            }

            if ($fileSize >  25000000) {
                $request->session()->flash('message', 'file size exceeded the limit.');
                return redirect()->route('get-quote');
            }
        }
        
        $files = [];
            
        // check if have some files attache tha add into db with respect to order id
        if ($request->hasfile('file')) {
            foreach($request->file('file') as $file)
            {
                $fileName = uniqid().'_'.time().'_'.$file->getClientOriginalName();
                $filePath = $file->storeAs('uploads' , $fileName, 'public');

                array_push( $files, $filePath);

                File::create([
                     "order_id" => $order->id,
                     "file_path" => $filePath
                ]);
            }
            
        }

        $data = [
                'user' =>$user,
                'password'=>$password,
                'files'=>$files,
                'order'=>$order,
                'flag'=>$flag,
                ];
// dd($data);
        // Send mail to user
        Mail::to($request->email)->send(new UserCreateOrderMail($data));

        // Send mail to admin
        Mail::to(env('MAIL_FROM_ADDRESS', 'info@embroideredpatchesmaker.com') )->send(new OrderAdminMail($order,$files,$user));

        return redirect()->back()->with('success' , 'Quotation Submited successfully. Check your email for further details!');
    }
    
        public function service_order(Request $request){

        $service = new Service();

        $service->width = $request->width;
        $service->height = $request->height;
        $service->service = $request->service;
        $service->type = $request->type;
        $service->quantity = $request->quantity;
        $service->deadline = $request->deadline;
        $service->name = $request->name;
        $service->email = $request->email;
        $service->phone = $request->phone;
        $service->details = $request->details;
        $service->file = $request->file;
        
        $file = $request->file('file');
        if ($request->hasFile('file')) {
            $fileName = time() . '.' . $request->file('file')->getClientOriginalExtension();
            $path = $request->file('file')->storeAs('images', $fileName, 'public');
            $service->file = $path;
        }
        
        $data = [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'details' => $request->details,
                'height' => $request->height,
                'width' => $request->width,
                'service' => $request->service,
                'type' => $request->type,
                'quantity' => $request->quantity,
                'deadline' => $request->deadline,
                ];
             dd($data);   
            Mail::to('info@embroideredpatchesmaker.com')->send(new sAdminMail($data,$path));
            Mail::to($request->email)->send(new sUserMail($data,$path));
        
        $service->save();

        return redirect()->back()->with('success' , 'Your Order Submited successfully!');
    }
    public function invoice(Request $request)
    {
       
        if ($request->query('reference')) {
            $invoice = Invoice::where(['ref_no' => $request->query('reference'), 'status_id' => 4])->firstOrFail();
            $order   = Order::where(['id' => $invoice->order_id])->firstorFail();
            
            if (session('userData.userId') !=  $invoice->user_id) {
                session()->forget('userData');
            }


            return view('invoice', compact('invoice', 'order'));
        }

        return redirect()->route('order');
    }
    
    public function order_service(Request $request)
    {
        $service = $request->service; 
        // dd($service);
        // $request->session()->put('service', $service);
        return redirect()->route('get-quote')->with('service', $service);
    }

}
