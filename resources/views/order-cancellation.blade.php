@extends('include.main')

@section('title', 'Cancellation Policy – Flexible and Hassle-Free Cancellations')
@section('description', 'Understand our simple cancellation process with Embroidered Patches Maker making it easy to manage changes while maintaining trust and customer care.')
@section('canonical', config('app.url') . Request::path() )

@section('content')

	<script src="https://kit.fontawesome.com/ba08ce9de4.js" crossorigin="anonymous"></script>

    <section class="text-sm">
        <div class="px-7 container mx-auto py-8">
            <div class=" lg:mx-8">
                <H1 class="text-center pb-3 text-4xl font-semibold text-red-600">Order Cancellation Policy</H1>
                    <p class="lg:px-4 py-2 text-black">Embroidered Patches Maker believes in being highly approachable and flexible for its clients. This is the reason, order cancellation policies are being forged, and keeping clients reassured that they have complete charge of the order.</p>
                    
                    
                    <p class="lg:px-4 py-4 text-black">Orders can only be canceled within 24 hours of post-order placement. Order cancellation requests would be subjected to the following % deduction:</p>
                    
                    <ul>
                       	<p class="lg:px-4 mb-2 text-black"> <i class="fa-solid fa-angle-right mr-2 text-red-600"></i>Order cancellation requests placed after 24 hours would be subjected to a 10% deduction</p>
                        <p class="lg:px-4 mb-2 text-black"> <i class="fa-solid fa-angle-right mr-2 text-red-600"></i>Order cancellation requests placed after 48 hours would be subjected to a 30% deduction</p>
                        <p class="lg:px-4 mb-2 text-black"> <i class="fa-solid fa-angle-right mr-2 text-red-600"></i>Order cancellation requests placed after 72 hours would be subjected to a 60% deduction</p>
                        <p class="lg:px-4 mb-2 text-black"> <i class="fa-solid fa-angle-right mr-2 text-red-600"></i>Order cancellation requests placed after 72 hours would only get a refund of shipping charges</p>
                        <p class="lg:px-4 mb-2 text-black"> <i class="fa-solid fa-angle-right mr-2 text-red-600"></i>Order cancellation requests placed after the parcel is dispatched, won’t be catered to, and no refund shall be made</p>
                    </ul>
                    <p class="lg:px-4 py-4 text-black">The clients can easily track the progress of their patches being designed. So, that they can easily know what is going on with their designs and how it is being done which gives them a sense of relief and satisfaction.</p>
            </div>
         </div>
    </section>

@endsection
