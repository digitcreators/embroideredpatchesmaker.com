@extends('include.main')

@section('title', 'Embroidered Patches Maker Refund Policy – Clear & Fair')
@section('description', "Learn about our fair refund process. Embroidered Patches Maker values customer satisfaction and ensures transparent refund terms for every order.")
@section('canonical', config('app.url') . Request::path() )

@section('content')
	<script src="https://kit.fontawesome.com/ba08ce9de4.js" crossorigin="anonymous"></script>
    <section class="text-black text-sm">
        <div class="px-7 container mx-auto py-8">
            <div class=" lg:mx-8">
                <H1 class="text-center pb-3 text-4xl font-semibold text-red-600">Refund Policy</H1>
                    <p class=" px-4 py-2">Embroidered Patches Maker is known for being highly customer focused with its service and commitments. The customer support team is always available to render solutions to any problems that could have been evoking the order cancellation or refund claim from the other end. However, if the refund claim is made for any genuine reason, following refund policies would be effective.</p>
                    <p class=" px-4  mt-2">Refunds will be only applicable, if:</p>
                    
                    <ul class="pt-4">
                        <p class="flex ml-10 mb-2"> 
                            <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>
                            The order was canceled within the suggested time frame. Only a certain % of the refund shall be made as discussed in the order cancellation policy.
                        </p>
                        <p class="flex ml-10 mb-2"> 
                            <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>
                            The payment was deducted twice, by mistake.
                        </p>
                        <p class="flex ml-10 mb-2"> 
                            <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>
                            The wrong product was sent to you. However, in such situations, a return and exchange policy might also be applicable.
                        </p>
                        <p class="flex ml-10 mb-2">
                            <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>
                            The size, color, or any of the brief was missed by us, and the customisation was not done accordingly.
                        </p>
                    </ul>
                    <p class=" px-4 pt-3">Refund will NOT be applicable, if:</p>
                    
                    <ul class="pt-4">
                        <p class="flex ml-10 mb-2"> 
                            <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>
                                The buyer changes their mind and no genuine reason is given to claim a refund.
                        </p>
                        <p class="flex ml-10 mb-2">
                            <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>
                            The buyer is not satisfied with the quality of the end product.
                        </p>
                        <p class="flex ml-10 mb-2"> 
                            <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>
                            The buyer is not satisfied with the design, because before forwarding it to the production team, design approval is taken from the buyer.
                        </p>
                        <p class="flex ml-10 mb-2">
                            <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>
                            The buyer is not active during the process of refund.
                        </p>
                        <p class="flex ml-10 mb-2">
                            <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>
                            The buyer involves a third party like a friend, family, or lawyer, instead of making a claim itself.
                        </p>
                    </ul>
                    <p class=" px-4 py-2">Embroidered Patches Maker holds the right to refuse the refund claim from the client’s end.</p>
            </div>
         </div>
    </section>

@endsection
