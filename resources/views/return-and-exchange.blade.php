@extends('include.main')

@section('title', 'Return & Exchange Policy - Embroidered Patches Maker Guidelines')
@section('description', "Understand the Return & Exchange Policy at Embroidered Patches Maker. Learn about our refund process, eligibility, and exchange terms for custom patches.")
@section('canonical', config('app.url') . Request::path() )

@section('content')
	<script src="https://kit.fontawesome.com/ba08ce9de4.js" crossorigin="anonymous"></script>
    <section class="text-black text-sm">
        <div class="px-7 container mx-auto py-8">
            <div class=" lg:mx-8">
                <H1 class="text-center pb-3 text-3xl font-bold text-red-600">Return and Exchange Policy</H1>
                    <p class=" px-4 py-2">Embroidered Patches Maker offers a return and exchange policy that keeps buyer reassured that they can return, and exchanged in case any one or more than more circumstances takes place:</p>
                    
                    <ul class="pt-4">
                        <p class="flex ml-10 mb-2"> <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>The delivered product was
                            different from what was ordered.</p>
                        <p class="flex ml-10 mb-2"> <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>The delivered product was
                            damaged. In this situation, an evidence needs to be presented while making the
                            claim.</p>
                        <p class="flex ml-10 mb-2"> <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>The delivered product was of
                            the wrong size.</p>
                        <p class="flex ml-10 mb-2"> <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>The customisation of the
                            delivered product was not done according to the brief.</p>
                    </ul>
                    <p class=" px-4 py-4">However, the return and exchange policy will not be effective if:</p>
                    
                    <ul class="pt-4">
                        <p class="flex ml-10 mb-2"> <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>The delivered product was
                            perfect, and none of the situations above was satisfied.</p>
                        <p class="flex ml-10 mb-2"> <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>The brief shared with us was
                            wrong, and now the client wishes a refund.</p>
                        <p class="flex ml-10 mb-2"> <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>There was a delay in delivery
                            from the logistics end.</p>
                        <p class="flex ml-10 mb-2"> <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>The order was returned due to
                            the wrong address shared by the client.</p>
                        <p class="flex ml-10 mb-2"> <i class="mt-1 fa-solid fa-angle-right mr-2 text-red-600"></i>The buyer involves a third
                            party like a friend, family, or lawyer, instead of making a claim itself.</p>
                    </ul>
                    <p class=" px-4 py-4">If the mistake occurs from our end, the shipping charges would be borne by us. If not, the client would be responsible.</p>
            </div>
         </div>
    </section>

@endsection
