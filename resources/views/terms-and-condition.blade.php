@extends('include.main')

@section('title', 'Embroidered Patches Maker Terms and Conditions')
@section('description', 'Read clear, honest policies that guide our service. Embroidered Patches Maker ensures fairness,
transparency, and complete reliability in every order.')
@section('canonical', config('app.url') . Request::path() )

@section('content')
<script src="https://kit.fontawesome.com/ba08ce9de4.js" crossorigin="anonymous"></script>
<style>
    .terms-con svg {
        width: 20px !important;
        height: 20px !important;
    }
</style>
<section class="">
    <div class="px-7 container mx-auto py-8 text-black text-sm">
        <div class=" lg:mx-8">
            <H1 class="text-center pb-3 text-4xl font-semibold text-red-600">Terms and Conditions</H1>
            <p class=" px-4 py-2 pt-2">Embroidered Patches Maker offers a return and exchange policy that keeps buyer
                reassured that they can return, and exchanged in case any one or more than more circumstances takes
                place:</p>

            <ul class="terms-con pt-5">
                <li class="flex ml-10 mb-3">
                    <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>Our craftsmen rely on the brief
                    shared by you. This means you have to share as much information as you
                    can. Our team of designers understands your brief and works according to it.
                </li>
                <li class="flex ml-10 mb-3">
                    <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>
                    You can acquire an unlimited number of free revisions in the digital draft shared with you. Once you
                    have
                    approved the digital draft, no changes can be catered. However, you can concern customer support to
                    share your
                    requirements and according to the circumstance, the team would try their best to cater to you.
                </li>
                <li class="flex ml-10 mb-3">
                    <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>
                    You own the ownership of all the designs or logos you share with us. Embroidered Patches Maker is
                    not the real
                    owner of the patches. Also, if the designer designs the logo/patch/trademark/design for you, the end
                    product
                    would still belong to you.
                </li>
                <li class="flex ml-10 mb-3">
                    <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>
                    The buyer needs to be assured that the design they submit does not belong to any other company. In
                    such
                    situations, Embroidered Patches Maker has the right to take legal action against the client.
                </li>
                <li class="flex ml-10 mb-3">
                    <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>
                    Our company does deal with international orders. In such cases, the buyer would be solely
                    responsible for
                    the shipping and duty charges.
                </li>
                <li class="flex ml-10 mb-3">
                    <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>
                    Once a customized order is placed, it can only be canceled within 24 hours. After 24 hours, only a
                    certain
                    amount would be refunded. To know the exact amount, refer to the order cancellation policy.
                </li>
                <li class="flex ml-10 mb-3">
                    <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>
                    Embroidered Patches Maker will not be responsible if the shipping time is affected due to the wrong
                    address or
                    information submitted from the other end.
                </li>
            </ul>
            <p class=" px-4 py-4">When an order is placed, it is considered that the client has read, understood, and
                agreed to the terms and conditions.</p>
        </div>
    </div>
</section>

@endsection