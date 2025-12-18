@extends('include.main')
@section('title', 'Invoice')
@section('description', '')
@section('canonical', config('app.url') . Request::path())

@section('content')
<style>
    .grid-cols-12{
        grid-template-columns: repeat(12, minmax(0, 1fr));
    }
    .cols-span-4{
        grid-column: span 4 / span 4;
    }
    li.space-x-3.px-6.text-gray-600 {
        padding-bottom: 10px;
    }
</style>
    <section>
        <div class=" lg:mx-6 pb-4">
            <div class="grid px-8 pb-4">
                <p class="text-4xl text-center   font-bold mt-6">
                    Proceed With Payment
                </p>
                <!--<hr class="border border-color-secondry bg-primary-two w-full sm:w-40 h-[0.35rem] my-3 mx-auto">-->
            </div>
            <div class="mx-auto">
                <div class="grid grid-cols-12 px-4 space-y-4">
                    <div class="cols-span-4"></div>
                    <div class="cols-span-4 border rounded-2xl " style="box-shadow: 0 0 5px 2px rgb(0 0 0 / 16%);">
                        <h4 class="bg-[#D52B1E] py-3 px-5 rounded-t-lg text-xl text-center text-white font-bold">Order Summary</h4>
                        <hr class="border-[2px]">
                        <ul class="my-2 space-y-1 invoice-list ">
                            <li class="space-x-3 px-6 text-gray-600 mt-2"><span class="font-semibold">Patch Type:</span> <strong class="float-right">
                                    {{ $order->patch_type }} </strong></li>
                            <li class="space-x-3 px-6 text-gray-600"><span class="font-semibold">Coverage:</span> <strong
                                    class="float-right">{{ $order->coverage }}</strong></li>
                            <li class="space-x-3 px-6 text-gray-600"><span class="font-semibold">Quantity:</span> <strong
                                    class="float-right">{{ $order->quantity }}</strong></li>
                            <li class="space-x-3 px-6 text-gray-600"><span class="font-semibold">Delivery:</span> <strong
                                    class="float-right">{{ $order->delivery }}</strong></li>
                            <li class="space-x-3 px-6 text-gray-600"><span class="font-semibold">Currency:</span> <strong
                                    class="float-right">{{ strtoupper($invoice->currency) }}</strong></li>
                            <li class="space-x-3 px-6 text-gray-600"><span class="font-semibold">Name:</span> <strong
                                    class="float-right">{{ $order->user->name }}</strong></li>
                            <li class="space-x-3 px-6 text-gray-600"><span class="font-semibold">Email:</span> <strong
                                    class="float-right">{{ $order->user->email }}</strong></li>
                            <li class="space-x-3 px-6 text-gray-600"><span class="font-semibold">Phone:</span> <strong
                                    class="float-right">{{ $order->phone }}</strong></li>
                            <hr class="border-[2px]">
                            <li class="space-x-3 text-xl text-primary-two py-3 px-6"><strong>Total Amount:</strong><strong
                                    class="float-right ">{{ addCurrency($invoice->amount) }}</strong></li>
                        </ul>

                        <hr class="border-[2px]">

                        <div class="w-full px-6 py-4">
                            <a href="{{ url('https://checkout.cheapresumewriter.com/payment?reference=' . $invoice->ref_no . '&gateway=stripe&source=epm') }}"
                                class="btn block bg-[#D52B1E] text-white hover:bg-red-500">
                                {{ 'Pay ' . addCurrency($invoice->amount) }}
                            </a>
                        </div>

                        <div class="flex flex-row justify-center space-x-6">
                            <img src="{{ asset('imgs/payments/professional-cv.png') }}" class="h-14 w-14">
                            <img src="{{ asset('imgs/payments/clutch.png') }}" class="h-14 w-14">
                            <img src="{{ asset('imgs/payments/top-rated.png') }}" class="h-14 w-14">
                        </div>

                        <p class="text-lg text-center my-4">We Accept</p>
                        <img src="{{ asset('imgs/payments/transactions.png') }}" class="mx-auto my-4">

                        <p class="text-lg text-center my-2 px-2">By proceeding to checkout you accept our</p>
                        <div class="text-red-500 text-lg text-center mb-6">
                            <a class="text-[#d52b1e]" href="{{ route('terms-and-condition') }}">
                                Terms & Conditions
                            </a>
                        </div>
                    </div>
                    <div class="cols-span-4"></div>
                </div>
            </div>
        </div>
    </section>
@endsection