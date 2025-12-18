@extends('include.main')
@section('title' , 'Samples from Embroidered Patches Maker – Crafted to Impress')
@section('description' , 'Explore detailed sample patches by Embroidered Patches Maker showcasing fine craftsmanship,
accurate stitching, and outstanding fabric quality.')
@section('canonical', config('app.url') .Request::path() )

@section('content')
<style>
    .tablinks {
        width: 100%;
        border: none;
        color: var(--color-primary);
        font-weight: 500;
        margin: 20px 0px 0;
        padding: 10px 30px;
        border: 2px solid var(--color-primary);
    }

    .tablinks.active {
        background-color: var(--color-secondary);
        color: white;
        border-color: red;
    }

    .active {
        background: linear-gradient(to top, #f9ae41, #ec6f3f);
        color: #fff;
        border: 3px solid;
    }

    .portfolio-box {
        background: #fff;
        border-radius: 3px;
        border: 2px solid var(--color-secondary);
        box-shadow: 0px 3px 3px 1px #003448;
        padding: 15px;
        position: relative;
        text-align: center;
    }

    .content {
        border-bottom: none !important;
        border-top: none !important;
        padding: 0rem;
        box-shadow: 5px -3px 11px 0px #fafbff;
    }

    .tabcontent {
        box-shadow: 0px 0px 8px 1px #a0a1a1;
        margin-top: 2rem;
        padding: 1.5rem;
        border-top: 1px solid var(--color-secondary);
        border-bottom: 1px solid var(--color-secondary);
        border-radius: 0.5rem;
    }

    .back-btn {
        background: #c60226;
        color: white;
        font-weight: 500;
    }
</style>
<div class="overflow-hidden">
    <div class="px-10 py-16 mx-auto sm:max-w-xl md:max-w-full lg:max-w-screen-xl md:px-24 lg:px-8 lg:py-10">
        <h1 class=" text-center text-4xl font-semibold mb-4 text-black">Custom Patches Samples
        </h1>`
        <section class="">
            <div class="container mx-auto">
                <div class=" mx-4">
                    <div class="grid grid-cols-1 lg:grid-cols-5 md:grid-cols-3 gap-6">
                        <div>
                            <button class="tablinks btn-white btn-sm rounded" onclick="openTab(event, 'services')"
                                id="defaultOpen">
                                Services
                            </button>
                        </div>

                        <div>
                            <button class="tablinks btn-white btn-sm rounded" onclick="openTab(event, 'digitizing')">
                                Digitizing
                            </button>

                        </div>
                        <div>
                            <button class="tablinks btn-white btn-sm rounded" onclick="openTab(event, 'labels')">
                                Labels
                            </button>

                        </div>
                        <div>
                            <button class="tablinks btn-white btn-sm rounded" onclick="openTab(event, 'pins')">
                                Pins
                            </button>

                        </div>
                        <div>
                            <button class="tablinks btn-white btn-sm rounded" onclick="openTab(event, 'hangtags')">
                                Hang Tags
                            </button>

                        </div>
                    </div>
                    <!-- SERVICES TAB CONTENT -->
                    <div id="services" class="tabcontent">
                        <div class="container mx-auto pt-8">
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 text-black">
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'hat-patches')">
                                    Hat Patches
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'iron-on-patches')">
                                    Iron On Patches
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'jacket-patches')">
                                    Jacket Patches
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'logo-patches')">
                                    Logo Patches
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'military-patches')">
                                    Military Patches
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'name-patches')">
                                    Name Patches
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'pvc-patches')">
                                    PVC Patches
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'uniform-patches')">
                                    Uniform Patches
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'velcro-patches')">
                                    Velcro Patches
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'morale-patches')">
                                    Morale Patches
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'police-patches')">
                                    Police Patches
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'soccer-patches')">
                                    Soccer Patches
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'motorcycle-patches')">
                                    Motorcycle Patches
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'fire-department-patches')">
                                    Fire Department Patches
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'business-patches')">
                                    Business Patches
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'vector-art')">
                                    Vector Art
                                </button>

                            </div>
                        </div>
                    </div>



                    <!-- DIGITIZING TAB CONTENT -->
                    <div id="digitizing" class="tabcontent hidden">
                        <div class="pt-8">
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8 justify-center text-white">

                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'logo-digi')">
                                    Logo Digitizing
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'cap-digi')">
                                    Cap Digitizing
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'puff-digi')">
                                    3D Puff Digitizing
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'chenille-digi')">
                                    Chenille Digitizing
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'applique-digi')">
                                    Applique Digitizing
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'back-digi')">
                                    Jacket Back Digitizing
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'vector-digi')">
                                    Vector Artwork Conversion
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'tshirt-digi')">
                                    T-Shirt Embroidery Digitizing
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'sleeve-digi')">
                                    Sleeve Digitizing
                                </button>

                            </div>
                        </div>
                    </div>

                    <div id="labels" class="tabcontent hidden">
                        <div class="pt-8">
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8 justify-center text-white">

                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'clothing-labels')">
                                    Clothing Labels
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'woven-labels')">
                                    Woven Labels
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'woven-cotton-labels')">
                                    Woven Cotton Labels
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'satin-woven-labels')">
                                    Satin Woven Labels
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'printed-satin-labels')">
                                    Printed Satin Labels
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'screen-printed-labels')">
                                    Screen Printed Labels
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'cotton-labels')">
                                    Cotton Labels
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'dye-sublimation-labels')">
                                    Dye Sublimation Labels
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'tyvek-labels')">
                                    Tyvek Labels
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'tpu-labels')">
                                    TPU Labels
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'heat-transfer-labels')">
                                    Heat Transfer Labels
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'woven-ribbon')">
                                    Woven Ribbon
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'stock-woven')">
                                    Stock Woven Labels
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'raised-silicone-labels')">
                                    Raised Silicone Labels
                                </button>


                            </div>
                        </div>
                    </div>

                    <div id="pins" class="tabcontent hidden">
                        <div class="pt-8">
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8 justify-center text-white">
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'hard-enamel-pins')">
                                    Hard Enamel Pins
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'soft-enamel-pins')">
                                    Soft Enamel Pins
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'die-struck-pins')">
                                    Die Struck Pins
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'printed-metal-pins')">
                                    Printed Metal Pins
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'safety-pins')">
                                    Safety Pins
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="hangtags" class="tabcontent hidden">
                        <div class="pt-8">
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8 justify-center text-white">

                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'cardstock-hang-tags')">
                                    Cardstock Hang Tags
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'exclusive-hang-tags')">
                                    Exclusive Hang Tags
                                </button>
                                <button class="portfolio-box border border-white py-3 rounded text-black font-semibold"
                                    onclick="openTab(event, 'hang-tag-string')">
                                    Hang Tag String
                                </button>

                            </div>
                        </div>
                    </div>


                    <!------------------- Tab content head div -------------------->
                    <div class="content pt-8 mt-6">

                        <!---------------------Embroidered------------->
                        <div id="police-patches" class="tabcontent">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Services
                                </button>
                            </div>

                            <!--Web Design 2 -->
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Police Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Police_Patches_1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Police Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Police_Patches_2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Police Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Police_Patches_3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Police Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Police_Patches_4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Police Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Police_Patches_5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Police Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Police_Patches_6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-------------------- iron ----------->
                        <div id="iron-on-patches" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Services
                                </button>
                            </div>
                            <!--Web Design 2 -->
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Iron Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-images/iron-patches1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Iron Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-images/iron-patches2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Iron Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-images/iron-patches3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Iron Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-images/iron-patches4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Iron Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-images/iron-patches5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Iron Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-images/iron-patches6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--------------------hat----------------->
                        <div id="hat-patches" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Services
                                </button>
                            </div>
                            <!--Web Design 2 -->
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Hat Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-images/Hat-patches1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Hat Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-images/Hat-patches2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Hat Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-images/Hat-patches3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Hat Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-images/Hat-patches4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Hat Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-images/Hat-patches5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Hat Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-images/Hat-patches6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------Custom Lanyards------------->
                        <div id="uniform-patches" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Services
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Uniform Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Uniform_Patches_1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Uniform Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Uniform_Patches_2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Uniform Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Uniform_Patches_3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Uniform Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Uniform_Patches_4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Uniform Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Uniform_Patches_5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Uniform Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Uniform_Patches_6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------Custom Wristband------------->
                        <div id="motorcycle-patches" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Services
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Motorcycle Patches - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/Motorcycle_patches_1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Motorcycle Patches - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/Motorcycle_patches_2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Motorcycle Patches - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/Motorcycle_patches_3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Motorcycle Patches - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/Motorcycle_patches_4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Motorcycle Patches - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/Motorcycle_patches_5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Motorcycle Patches - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/Motorcycle_patches_6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------Leather------------->
                        <div id="jacket-patches" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Services
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Jacket Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/jacket-service-1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Jacket Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-leather2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Jacket Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/jacket-service-4.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Jacket Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-leather4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Jacket Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/jacket-service-5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Jacket Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-leather5.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------Football------------->
                        <div id="logo-patches" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Services
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Logo Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Logo-Patches1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Logo Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Logo-Patches2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Logo Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Logo-Patches3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Logo Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Logo-Patches4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Logo Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Logo-Patches5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Logo Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Logo-Patches6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------Label Printing------------->
                        <div id="morale-patches" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Services
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Morale Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Morale_Patches_1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Morale Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Morale_Patches_2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Morale Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Morale_Patches_3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Morale Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Morale_Patches_4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Morale Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Morale_Patches_5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Morale Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/Morale_Patches_6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------name------------->
                        <div id="name-patches" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Services
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Name Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/name-patches1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Name Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/name-patches-2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Name Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/name-patches3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Name Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/name-patches4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Name Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/name-patches5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Name Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/name-patches6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------PVC------------->
                        <div id="pvc-patches" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Services
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="PVC Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-images/PVC_Patches_1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="PVC Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-images/PVC_Patches_2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="PVC Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-images/PVC_Patches_3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="PVC Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-images/PVC_Patches_4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="PVC Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-images/PVC_Patches_5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="PVC Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-images/PVC_Patches_6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------Military------------->
                        <div id="military-patches" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Services
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Military Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-military1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Military Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-military2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Military Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-military3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Military Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-military4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Military Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-military5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Military Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-military6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------Navy------------->
                        <div id="fire-department-patches" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Services
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Fire Department Patches - Portfolio" loading="lazy" width="229"
                                            height="224" src="{{asset('images/fire-service1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Fire Department Patches - Portfolio" loading="lazy" width="229"
                                            height="224" src="{{asset('images/fire-service2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Fire Department Patches - Portfolio" loading="lazy" width="229"
                                            height="224" src="{{asset('images/fire-service3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Fire Department Patches - Portfolio" loading="lazy" width="229"
                                            height="224" src="{{asset('images/fire-service4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Fire Department Patches - Portfolio" loading="lazy" width="229"
                                            height="224" src="{{asset('images/fire-service5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Fire Department Patches - Portfolio" loading="lazy" width="229"
                                            height="224" src="{{asset('images/fire-service6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="velcro-patches" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Services
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Velcro Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/velcro-service 1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Velcro Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/velcro-service 2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Velcro Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/velcro-service 3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Velcro Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/velcro-service 4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Velcro Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/velcro-service 5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Velcro Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/velcro-service 6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="soccer-patches" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Services
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Soccer Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/soccer-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Soccer Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/soccer-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Soccer Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/soccer-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Soccer Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/soccer-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Soccer Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/soccer-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Soccer Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/soccer-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="business-patches" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Services
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Business Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/business-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Business Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/business-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Business Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/business-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Business Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/business-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Business Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/business-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Business Patches - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/business-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="vector-art" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Services
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Vector Art - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/vector-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Vector Art - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/vector-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Vector Art - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/vector-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Vector Art - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/vector-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Vector Art - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/vector-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Vector Art - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/vector-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>

                    <div class="content">
                        <!---------------------Embroidered------------->
                        <div id="logo-digi" class="tabcontent">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Digitizing
                                </button>
                            </div>
                            <!--Web Design 2 -->
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Logo Digitizing - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/logo-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Logo Digitizing - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/logo-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Logo Digitizing - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/logo-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Logo Digitizing - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/logo-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Logo Digitizing - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/logo-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Logo Digitizing - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/logo-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-------------------- iron ----------->
                        <div id="cap-digi" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Digitizing
                                </button>
                            </div>
                            <!--Web Design 2 -->
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Cap Digitizing - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cap-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Cap Digitizing - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cap-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Cap Digitizing - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cap-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Cap Digitizing - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cap-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Cap Digitizing - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cap-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Cap Digitizing - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cap-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--------------------hat----------------->
                        <div id="applique-digi" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Digitizing
                                </button>
                            </div>
                            <!--Web Design 2 -->
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Applique Digitizing - Portfolio" loading="lazy" width="229"
                                            height="224" src="{{asset('images/applique-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Applique Digitizing - Portfolio" loading="lazy" width="229"
                                            height="224" src="{{asset('images/applique-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Applique Digitizing - Portfolio" loading="lazy" width="229"
                                            height="224" src="{{asset('images/applique-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Applique Digitizing - Portfolio" loading="lazy" width="229"
                                            height="224" src="{{asset('images/applique-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Applique Digitizing - Portfolio" loading="lazy" width="229"
                                            height="224" src="{{asset('images/applique-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Applique Digitizing - Portfolio" loading="lazy" width="229"
                                            height="224" src="{{asset('images/applique-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------Custom Lanyards------------->
                        <div id="chenille-digi" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Digitizing
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Chenille Digitizing - Portfolio" loading="lazy" width="229"
                                            height="224" src="{{asset('images/Chenille-Patches-1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Chenille Digitizing - Portfolio" loading="lazy" width="229"
                                            height="224" src="{{asset('images/Chenille-Patches-2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Chenille Digitizing - Portfolio" loading="lazy" width="229"
                                            height="224" src="{{asset('images/Chenille-Patches-3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Chenille Digitizing - Portfolio" loading="lazy" width="229"
                                            height="224" src="{{asset('images/Chenille-Patches4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Chenille Digitizing - Portfolio" loading="lazy" width="229"
                                            height="224" src="{{asset('images/Chenille-Patches5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Chenille Digitizing - Portfolio" loading="lazy" width="229"
                                            height="224" src="{{asset('images/Chenille-Patches6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------Custom Wristband------------->
                        <div id="puff-digi" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Digitizing
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="3D Puff - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/3d-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="3D Puff - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/3d-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="3D Puff - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/3d-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="3D Puff - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/3d-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="3D Puff - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/3d-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="3D Puff - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/3d-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------Leather------------->
                        <div id="back-digi" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Digitizing
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Jacket Back - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/back-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Jacket Back - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/back-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Jacket Back - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/back-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Jacket Back - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/back-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Jacket Back - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/back-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Jacket Back - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/back-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------Football------------->
                        <div id="vector-digi" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Digitizing
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Vector Digitizing - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/vac-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Vector Digitizing - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/vac-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Vector Digitizing - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/vac-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Vector Digitizing - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/vac-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Vector Digitizing - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/vac-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Vector Digitizing - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/vac-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------Label Printing------------->
                        <div id="tshirt-digi" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Digitizing
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Tshirt Digitizing - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-tshirt1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Tshirt Digitizing - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-tshirt2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Tshirt Digitizing - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-tshirt3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Tshirt Digitizing - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-tshirt4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Tshirt Digitizing - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-tshirt5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Tshirt Digitizing - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-tshirt6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------name------------->
                        <div id="sleeve-digi" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Digitizing
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Sleeve Digitizing - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/sleeve-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Sleeve Digitizing - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/sleeve-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Sleeve Digitizing - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/sleeve-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Sleeve Digitizing - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/sleeve-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Sleeve Digitizing - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/sleeve-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded"
                                            alt="Sleeve Digitizing - Portfolio" loading="lazy" width="229" height="224"
                                            src="{{asset('images/sleeve-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>

                    <div class="content">
                        <!---------------------Embroidered------------->
                        <div id="clothing-labels" class="tabcontent">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Labels
                                </button>
                            </div>
                            <!--Web Design 2 -->
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Clothing Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cl-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Clothing Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cl-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Clothing Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cl-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Clothing Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cl-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Clothing Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cl-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Clothing Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cl-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-------------------- iron ----------->
                        <div id="woven-labels" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Labels
                                </button>
                            </div>
                            <!--Web Design 2 -->
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Woven Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-wl1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Woven Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-wl2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Woven Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-wl3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Woven Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-wl4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Woven Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-wl5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Woven Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/sample-wl6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--------------------hat----------------->
                        <div id="woven-cotton-labels" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Labels
                                </button>
                            </div>
                            <!--Web Design 2 -->
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Woven Cotton - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/wcl-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Woven Cotton - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/wcl-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Woven Cotton - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/wcl-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Woven Cotton - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/wcl-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Woven Cotton - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/wcl-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Woven Cotton - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/wcl-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------Custom Lanyards------------->
                        <div id="satin-woven-labels" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Labels
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Satin Woven - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/swl-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Satin Woven - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/swl-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Satin Woven - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/swl-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Satin Woven - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/swl-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Satin Woven - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/swl-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Satin Woven - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/swl-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------Custom Wristband------------->
                        <div id="printed-satin-labels" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Labels
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Printed Satin - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/psl-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Printed Satin - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/psl-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Printed Satin - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/psl-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Printed Satin - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/psl-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Printed Satin - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/psl-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Printed Satin - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/psl-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------Leather------------->
                        <div id="screen-printed-labels" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Labels
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Screen Printed - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/spl-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Screen Printed - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/spl-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Screen Printed - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/spl-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Screen Printed - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/spl-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Screen Printed - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/spl-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Screen Printed - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/spl-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------Football------------->
                        <div id="cotton-labels" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Labels
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Cotton Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cotton-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Cotton Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cotton-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Cotton Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cotton-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Cotton Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cotton-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Cotton Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cotton-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Cotton Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cotton-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------Label Printing------------->
                        <div id="dye-sublimation-labels" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Labels
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Dye Sublimation - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/dye-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Dye Sublimation - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/dye-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Dye Sublimation - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/dye-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Dye Sublimation - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/dye-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Dye Sublimation - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/dye-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Dye Sublimation - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/dye-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------name------------->
                        <div id="tyvek-labels" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Labels
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Tyvek Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/tyvek-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Tyvek Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/tyvek-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Tyvek Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/tyvek-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Tyvek Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/tyvek-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Tyvek Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/tyvek-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Tyvek Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/tyvek-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------PVC------------->
                        <div id="tpu-labels" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Labels
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="TPU Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/tpu-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="TPU Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/tpu-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="TPU Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/tpu-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="TPU Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/tpu-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="TPU Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/tpu-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="TPU Labels - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/tpu-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------Military------------->
                        <div id="heat-transfer-labels" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Labels
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Heat Transfer - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/heat-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Heat Transfer - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/heat-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Heat Transfer - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/heat-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Heat Transfer - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/heat-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Heat Transfer - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/heat-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Heat Transfer - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/heat-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------Navy------------->
                        <div id="woven-ribbon" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Labels
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Woven Ribbon - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/wr-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Woven Ribbon - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/wr-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Woven Ribbon - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/wr-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Woven Ribbon - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/wr-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Woven Ribbon - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/wr-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Woven Ribbon - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/wr-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="stock-woven" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Labels
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Stock Woven - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/stock-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Stock Woven - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/stock-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Stock Woven - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/stock-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Stock Woven - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/stock-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Stock Woven - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/stock-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Stock Woven - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/stock-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="raised-silicone-labels" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Labels
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Raised silicon - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/raised-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Raised silicon - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/raised-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Raised silicon - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/raised-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Raised silicon - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/raised-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Raised silicon - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/raised-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Raised silicon - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/raised-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="content">
                        <!---------------------Embroidered------------->
                        <div id="hard-enamel-pins" class="tabcontent">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Pins
                                </button>
                            </div>
                            <!--Web Design 2 -->
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Hard Enamel - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/hard-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Hard Enamel - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/hard-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Hard Enamel - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/hard-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Hard Enamel - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/hard-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Hard Enamel - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/hard-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Hard Enamel - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/hard-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-------------------- iron ----------->
                        <div id="soft-enamel-pins" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Pins
                                </button>
                            </div>
                            <!--Web Design 2 -->
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Soft Enamel - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/soft-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Soft Enamel - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/soft-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Soft Enamel - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/soft-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Soft Enamel - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/soft-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Soft Enamel - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/soft-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Soft Enamel - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/soft-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--------------------hat----------------->
                        <div id="die-struck-pins" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Pins
                                </button>
                            </div>
                            <!--Web Design 2 -->
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Die Enamel - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/die-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Die Enamel - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/die-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Die Enamel - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/die-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Die Enamel - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/die-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Die Enamel - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/die-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Die Enamel - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/die-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------Custom Lanyards------------->
                        <div id="safety-pins" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Pins
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Safety Pins - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/safety-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Safety Pins - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/safety-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Safety Pins - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/safety-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Safety Pins - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/safety-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Safety Pins - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/safety-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Safety Pins - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/safety-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!---------------------Custom Wristband------------->
                        <div id="printed-metal-pins" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Pins
                                </button>
                            </div>
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Printed Pins - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/metal-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Printed Pins - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/metal-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Printed Pins - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/metal-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Printed Pins - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/metal-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Printed Pins - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/metal-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Printed Pins - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/metal-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="content">
                        <!---------------------Embroidered------------->
                        <div id="cardstock-hang-tags" class="tabcontent">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Hang Tags
                                </button>
                            </div>
                            <!--Web Design 2 -->
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="cardstock tags - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cardstock-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="cardstock tags - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cardstock-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="cardstock tags - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cardstock-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="cardstock tags - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cardstock-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="cardstock tags - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cardstock-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="cardstock tags - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/cardstock-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-------------------- iron ----------->
                        <div id="exclusive-hang-tags" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Hang Tags
                                </button>
                            </div>
                            <!--Web Design 2 -->
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Exclusive Tags - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/exclusive-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Exclusive Tags - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/exclusive-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Exclusive Tags - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/exclusive-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Exclusive Tags - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/exclusive-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Exclusive Tags - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/exclusive-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Exclusive Tags - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/exclusive-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--------------------hat----------------->
                        <div id="hang-tag-string" class="tabcontent hidden">
                            <div class="pt-4">
                                <button class="back-btn bg-gray-200 px-4 py-2 rounded hover:bg-gray-300"
                                    onclick="goBackToServices()">
                                    ← Go Back To Hang Tags
                                </button>
                            </div>
                            <!--Web Design 2 -->
                            <div class="pt-8">
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Hang tags - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/hang-sample1.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Hang tags - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/hang-sample2.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Hang tags - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/hang-sample3.webp')}}">
                                    </div>
                                </div>
                                <div class="grid grid-col-1 lg:grid-cols-3 gap-8 justify-center back-sample pt-10">
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Hang tags - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/hang-sample4.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Hang tags - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/hang-sample5.webp')}}">
                                    </div>
                                    <div class="portfolio-box bg-white rounded py-4">
                                        <img class="mx-auto content-image lazyloaded" alt="Hang tags - Portfolio"
                                            loading="lazy" width="229" height="224"
                                            src="{{asset('images/hang-sample6.webp')}}">
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </section>

    </div>
</div>

<script>
    function openTab(evt, tabName) {
        // Hide all tab content
        const tabcontent = document.querySelectorAll(".tabcontent");
        tabcontent.forEach(tab => tab.classList.add("hidden"));

        // Reset all buttons to default state
        const tablinks = document.querySelectorAll(".tablinks");
        tablinks.forEach(btn => {
            btn.style.backgroundColor = "transparent"; // default background
            btn.style.color = "black"; // default text
        });

        // Show the selected tab content
        document.getElementById(tabName).classList.remove("hidden");

        // Apply active styles to clicked button
        evt.currentTarget.style.backgroundColor = "var(--color-secondary)";
        evt.currentTarget.style.color = "white";
    }

    // Open first tab by default
    document.getElementById("defaultOpen").click();
</script>

<script>

    function goBackToServices() {
        // Hide all tabs
        document.querySelectorAll('.tabcontent').forEach(tab => tab.classList.add('hidden'));

        // Show the main services grid
        document.getElementById('services').classList.remove('hidden');

        // Hide the back button
        document.getElementById('backButton').classList.add('hidden');
    }

    // Optional: open first tab by default if needed
    // document.getElementById("defaultOpen").click();
</script>

@endsection