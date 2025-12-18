@extends('include.main1')
@section('title', 'Free Instant Quote – Get Accurate Pricing in Minutes')
@section('description', 'Request a free instant quote from Embroidered Patches Maker to get transparent, quick, and reliable pricing for all your custom patch needs.')
@section('canonical', config('app.url') . Request::path() )
@section('content')


<style>
    footer a {
    color: white !important;
    text-decoration: underline
}
.selectedPatch {
    border-color: #ef7e40; /* Tailwind blue-500 */
    background: linear-gradient(346deg, #15333d3d, #15333dd1);
  }
.border-transparent{
    border: 2px solid var(--color-primary);
    box-shadow: 3px 4px 8px 2px #77313f;
}
.swiper-button-prev{
    left: -4rem !important;
    background: var(--color-secondary);
    border-radius: 4rem;
    padding: 1.8rem;
    color: #ffffff !important;
}
.swiper-button-next{
    right:  -4rem !important;
    opacity: 1.35;
    background: var(--color-secondary);
    border-radius: 4rem;
    padding: 1.8rem;
    color: #ffffff !important;
}
.swiper-button-next:after, .swiper-button-prev:after{
   font-size: 21px !important;
   font-weight: 700;
}
.form-check label button {
    background: transparent;
    border: 0;
    font-size: 18px;
    height: 50PX;
    line-height: 2;
    overflow: hidden;
    position: relative;
    width: 90%;
    z-index: 0;
}
.form-check label button .form-check-input:checked {
    background: #193038 !important;
}
.form-check label button .form-check-input {
    background: transparent;
    border-color: #193038;
    border-radius: 5px !important;
    box-shadow: none !important;
    cursor: pointer;
    height: 40px;
    left: 0;
    margin: 0;
    position: absolute;
    width: 100%;
}

.btn_order input{
    margin-top: 0px !important;
}
.swiper{
    padding-top: 1.5rem !important;
    padding-bottom: 1.5rem !important;
}
.custom-radio-icon {
    position: absolute;
    left: 50%;
    bottom: 0;
    transform: translateX(-50%) translateY(50%);
    background: var(--color-secondary);
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex
;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 16px;
    pointer-events: none;
    transition: background 0.3s ease;
    opacity: 0;
}
.form-check-input:checked + .custom-radio-icon {
    opacity: 1;
}
@media (max-width: 767px) {
  .swiper-button-prev {
    top: 20rem !important;
    left: 5rem !important;
  }
  .swiper-button-next {
    top: 20rem !important;
    left: 13rem !important;
  }
}
.iti--separate-dial-code .iti__selected-dial-code{
    color: black !important;
}
.order-btn{
    background: linear-gradient(251deg, var(--color-primary), var(--color-secondary));
    border-radius: 0.5rem;
    font-size: 16px;
    padding: 9px 40px;
    border: 2px solid #ffffff;
}
.order-btn:hover{
    background: white;
    border: 2px solid var(--color-primary) !important;
    color: var(--color-primary) !important;
}
</style>
<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

<script src="https://cdn.jsdelivr.net/npm/vue@2.6.14/dist/vue.js"></script>
    <script>
        var initialService = "{{ session('service') }}";
    </script>
    <section class="order" style="background: #f4f5f7;">
        <div class="container lg:px-12 lg:mx-12 px-8">
            <h1 class="text-4xl text-center pt-12">
                Get Industry’s Fastest Quote in 30 Minutes Only
            </h1>
            
            @if (session('success'))
                <div id="success-alert" class="alert alert-success mx-28 text-center text-green-800 border bg-green-100 py-2 px-2 font-bold">
                    {{ session('success') }}
                </div>
            @endif

            <form  id="order_form" ref="form_data" method="POST" action="{{ route('order') }}" enctype="multipart/form-data">
                @csrf
            <div class="relative w-full px-6 py-6 max-w-7xl mx-auto text-sm" id="app">
              <div class="swiper mySwiper" >
                <div class="swiper-wrapper">
                    <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                      <label class="form-check-label cursor-pointer" for="Sublimation Print">
                      <img src="{{ asset('images/sublimation-print.webp') }}" alt="Sublimation Print" title="Sublimation Print" class="w-24 h-24 object-contain mx-auto">
                        <span class="block">
                            Sublimation Print
                        </span>
                        <button type="button" class="btn_order">
                            <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Sublimation Print" id="Sublimation Print" required
                            {{  (session('service') =="Sublimation Print") ? "checked" : "" }}>
                            <span v-if="service == 'Sublimation Print'" class="text-white absolute custom-radio-icon">
                                <i class="fa-regular fa-square-check"></i>
                            </span>
                        </button>
                    </label>
                    </div>
                  </div>
                    
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                      <label class="form-check-label cursor-pointer" for="Business Patches">
                      <img src="{{ asset('images/feature-business.webp') }}" alt="Business Patches" title="Business Patches" class="w-24 h-24 object-contain mx-auto">
                        <span class="block">
                            Business Patches
                        </span>
                        <button type="button" class="btn_order">
                            <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Business Patches" id="Business Patches" required
                            {{  (session('service') =="Business Patches") ? "checked" : "" }}>
                            <span v-if="service == 'Business Patches'" class="text-white absolute custom-radio-icon">
                                <i class="fa-regular fa-square-check"></i>
                            </span>
                        </button>
                    </label>
                    </div>
                  </div>
            
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                        <label class="form-check-label cursor-pointer" for="Motorcycle Patches">
                      <img src="{{ asset('images/feature-motorcycle.webp') }}" alt="Motorcycle Patches" tilte="Motorcycle Patches" class="w-24 h-24 object-contain mx-auto">
                        <span class="block">
                            Motorcycle Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Motorcycle Patches" id="Motorcycle Patches" required
                                {{  (session('service') =="Motorcycle Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Motorcycle Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                        <label class="form-check-label cursor-pointer" for="Jacket Patches">
                      <img src="{{ asset('images/feature-jacket.webp') }}" alt="Jacket Patches" title="Jacket Patches" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                            Jacket Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Jacket Patches" id="Jacket Patches" required
                                {{  (session('service') =="Jacket Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Jacket Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                      <label class="form-check-label cursor-pointer" for="Logo Patches">
                      <img src="{{ asset('images/feature-logo.webp') }}" alt="Logo Patches" title="Logo Patches" class="w-24 h-24 object-contain mx-auto">
                       <span class="block">
                            Logo Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Logo Patches" id="Logo Patches" required
                                {{  (session('service') =="Logo Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Logo Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                        <label class="form-check-label cursor-pointer" for="Velcro Patches">
                      <img src="{{ asset('images/feature-velcro.webp') }}" alt="Velcro Patches" title="Velcro Patches" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                           Velcro Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Velcro Patches" id="Velcro Patches" required
                                {{  (session('service') =="Velcro Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Velcro Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                        <label class="form-check-label cursor-pointer" for="hat-patches">
                      <img src="{{ asset('images/feature-hat.webp') }}" alt="Hat Patches" title="Hat Patches" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                            Hat Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Hat Patches" id="hat-patches" required
                                {{  (session('service') =="Hat Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Hat Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                        <label class="form-check-label cursor-pointer" for="Iron Patches">
                      <img src="{{ asset('images/feature-iron.webp') }}" alt="Iron Patches" title="Iron Patches" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                            Iron On Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Iron Patches" id="Iron Patches" required
                                {{  (session('service') =="Iron Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Iron Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                        <label class="form-check-label cursor-pointer" for="Vector Art">
                      <img src="{{ asset('images/feature-vector.webp') }}" alt="Vector Art" title="Vector Art" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                            Vector Art
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Vector Art" id="Vector Art" required
                                {{  (session('service') =="Vector Art") ? "checked" : "" }}>
                                <span v-if="service == 'Vector Art'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                     <label class="form-check-label cursor-pointer" for="Fire Department Patches">
                      <img src="{{ asset('images/feature-fire.webp') }}" alt="Fire Department Patches" title="Fire Department Patches" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                            Fire Department Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Fire Department Patches" id="Fire Department Patches" required
                                {{  (session('service') =="Fire Department Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Fire Department Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                        <label class="form-check-label cursor-pointer" for="Military Patches">
                      <img src="{{ asset('images/feature-military.webp') }}" alt="Military Patches" title="Military Patches" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                            Military Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Military Patches" id="Military Patches" required
                                {{  (session('service') =="Military Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Military Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                        <label class="form-check-label cursor-pointer" for="Name Patches">
                      <img src="{{ asset('images/feature-name.webp') }}" alt="Name Patches" title="Name Patches" class="w-24 h-24 object-contain mx-auto">
                       <span class="block">
                            Name Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Name Patches" id="Name Patches" required
                                {{  (session('service') =="Name Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Name Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                         <label class="form-check-label cursor-pointer" for="Soccer Patches">
                      <img src="{{ asset('images/feature-soccer.webp') }}" alt="Soccer Patches" title="Soccer Patches" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                            Soccer Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Soccer Patches" id="Soccer Patches" required
                                {{  (session('service') =="Soccer Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Soccer Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                         <label class="form-check-label cursor-pointer" for="Police Patches">
                      <img src="{{ asset('images/feature-police.webp') }}" alt="Police Patches" title="Police Patches" class="w-24 h-24 object-contain mx-auto">
                     <span class="block">
                            Police Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Police Patches" id="Police Patches" required
                                {{  (session('service') =="Police Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Police Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                         <label class="form-check-label cursor-pointer" for="Morale Patches">
                      <img src="{{ asset('images/feature-printed.webp') }}" alt="Morale Patches" title="Morale Patches" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                            Morale Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Morale Patches" id="Morale Patches" required
                                {{  (session('service') =="Morale Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Morale Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                        <label class="form-check-label cursor-pointer" for="pvc-badges">
                      <img src="{{ asset('images/feature-pvc.webp') }}" alt="PVC Patches" title="PVC Patches" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                            PVC Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="PVC / Rubber Badges" id="pvc-badges" required
                                {{  (session('service') =="PVC / Rubber Badges") ? "checked" : "" }}>
                                <span v-if="service == 'PVC / Rubber Badges'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                         <label class="form-check-label cursor-pointer" for="Uniform Patches">
                      <img src="{{ asset('images/feature-uniform.webp') }}" alt="Uniform Patches" title="Uniform Patches" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                            Uniform Patches
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Uniform Patches" id="Uniform Patches" required
                                {{  (session('service') =="Uniform Patches") ? "checked" : "" }}>
                                <span v-if="service == 'Uniform Patches'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                  
                  <div class="swiper-slide cursor-pointer lg:px-0 px-5" onclick="selectPatch(this)">
                    <div class="border-2 border-transparent rounded-lg text-center p-2 transition duration-300">
                         <label class="form-check-label cursor-pointer" for="Other Type">
                      <img src="{{ asset('images/feature-emb.webp') }}" alt="Other Type" title="Other Type" class="w-24 h-24 object-contain mx-auto">
                      <span class="block">
                            Other Type
                            </span>
                            <button type="button" class="btn_order">
                                <input class="form-check-input mt-0 hidden" name="patch_type" type="radio" v-model="service" value="Other Type" id="Other Type" required
                                {{  (session('service') =="Other Type") ? "checked" : "" }}>
                                <span v-if="service == 'Other Type'" class="text-white absolute custom-radio-icon">
                                    <i class="fa-regular fa-square-check"></i>
                                </span>
                            </button>
                        </label>
                    </div>
                  </div>
                
                  
                </div>
              </div>
    <!-- Arrows -->
    <div class="swiper-button-prev !text-black " ></div>
    <div class="swiper-button-next !text-black "></div>
</div>
               
                <div class="setp-two lg:mt-0 mt-5" ref="step2">
                    <div class="row">
                        <div class="col-12 col-lg-8">
                            <span class="h4 m-t-30">
                                Step 2. Customize Your Order
                            </span>
                            <p class="pt-3">Select all the accurate options to customize your patches order.</p>
                            <div class="row m-t-20 mb-4 align-items-end">
                                <div class="col-12 col-md-5">
                                    <label for="unit">Select Unit</label>
                                    <select v-model.string="unit" name="unit" id="unit" class="form-select unit_input" aria-label="Unit" required>
                                        <option value="Inch">Inches</option>
                                        <option value="CM">Centimeter</option>
                                        <option value="MM">Millimeter</option>
                                    </select>
                                </div>
                                <div class="col-12 col-md-3">
                                    <label for="height">Height</label>
                                    <input type="number" class="form-control unit_input" v-model.string="height" name="height" id="height" min="0" step="any" required placeholder="Height">
                                </div>
                                <div class="col-12 col-md-1 text-center text-bold">
                                    <span class="h3 ">x</span>
                                </div>
                                <div class="col-12 col-md-3">
                                    <label for="width">Width</label>
                                    <input type="number" class="form-control unit_input" v-model.string="width" name="width" id="width" min="0" step="any" required placeholder="Width">
                                </div>
                            </div>
                           <div class="row lead-time align-items-center">
                            <div class="col-12 col-md-4">
                                <div class="form-check p-3">
                                    <input class="form-check-input" type="radio" v-model="delivery" name="delivery" id="standard" value="Standard">
                                    <div class="row align-items-center">
                                        <div class="col-12">
                                            <label class="form-check-label" for="standard">
                                                <span class="h4">
                                                    Standard Delivery
                                                </span>
                                                <p>20 to 30 Days</p>
                                                <!-- 👇 Updated button to trigger radio selection -->
                                                <button type="button" onclick="document.getElementById('standard').click();">
                                                    <span>Select</span>
                                                </button>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        
                            <div class="col-12 col-md-4">
                                <div class="form-check p-3">
                                    <input class="form-check-input" type="radio" v-model="delivery" name="delivery" id="express" value="Express">
                                    <div class="row align-items-center">
                                        <div class="col-12">
                                            <label class="form-check-label" for="express">
                                                <span class="h4">
                                                    Express Delivery
                                                </span>
                                                <p>10 to 14 Days</p>
                                                <!-- 👇 Updated button to trigger radio selection -->
                                                <button type="button" onclick="document.getElementById('express').click();">
                                                    <span>Select</span>
                                                </button>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                            <hr />
                            <div class="row e-coverage">
                                <span class="h4 m-t-30">Embroidery Coverage</span>
                                <div class="col-12 col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="coverage" name="coverage" value="50% Coverage" id="50-coverage" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-3">
                                                <img src="{{asset('images/50  embroidery.webp')}}" class=" img-fluid" alt="50% Coverage" title="50% Coverage" loading="lazy" width="103" height="109">
                                            </div>
                                            <div class="col-6 col-md-9">
                                                <label class="form-check-label" for="50-coverage">
                                                    <span class="h5">
                                                        50% Coverage
                                                    </span>
                                                    <p>Twill backing will be used to make patch with 50% embroidery of the design on it.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="coverage" name="coverage" value="75% Coverage" id="75-coverage" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-3">
                                                <img src="{{asset('images/75  embroidery.webp')}}" class=" img-fluid" alt="75% Coverage" title="75% Coverage" loading="lazy" width="107" height="109">
                                            </div>
                                            <div class="col-6 col-md-9">
                                                <label class="form-check-label" for="75-coverage">
                                                    <span class="h5">
                                                        75% Coverage
                                                    </span>
                                                    <p>Embroidery will cover 75% or less of the surface area of the twill backing to create design and elements.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="coverage" name="coverage" value="100% Coverage" id="100-coverage" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-3">
                                                <img src="{{asset('images/100  embroidery.webp')}}" class=" img-fluid" alt="100% Coverage" title="100% Coverage" loading="lazy" width="111" height="109">
                                            </div>
                                            <div class="col-6 col-md-9">
                                                <label class="form-check-label" for="100-coverage">
                                                    <span class="h5">
                                                        100% Coverage
                                                    </span>
                                                    <p>Patch will be made of 100% embroidery be it the surface and the elements.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr class="mb-4" />
                            <span class="h4 mb-3">Select Required Quantity</span>
                            <div class="row mb-4 mt-3 quantity">
                                <div class="col-12 col-sm-6 col-md-4 d-flex align-items-center">
                                    <input class="form-check-input" type="radio" name="quantity_radio" value="25" id="25-pcs" required>
                                    <label class="form-check-label" for="25-pcs">
                                        <span class="h6">
                                            25 Pcs
                                        </span>
                                    </label>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 d-flex align-items-center">
                                    <input class="form-check-input" type="radio" name="quantity_radio" value="50" id="50-pcs" required >
                                    <label class="form-check-label" for="50-pcs">
                                        <span class="h6">
                                            50 Pcs
                                        </span>
                                    </label>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 d-flex align-items-center">
                                    <input class="form-check-input" type="radio"  name="quantity_radio" value="100" id="100-pcs" required>
                                    <label class="form-check-label" for="100-pcs">
                                        <span class="h6">
                                            100 Pcs
                                        </span>
                                    </label>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 d-flex align-items-center">
                                    <input class="form-check-input" type="radio"  name="quantity_radio" value="200" id="200-pcs" required>
                                    <label class="form-check-label" for="200-pcs">
                                        <span class="h6">
                                            200 Pcs
                                        </span>
                                    </label>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 d-flex align-items-center">
                                    <input class="form-check-input" type="radio" name="quantity_radio" value="300" id="300-pcs" required>
                                    <label class="form-check-label" for="300-pcs">
                                        <span class="h6">
                                            300 Pcs
                                        </span>
                                    </label>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 d-flex align-items-center">
                                    <input class="form-check-input" type="radio" name="quantity_radio" value="500" id="500-pcs" required>
                                    <label class="form-check-label" for="500-pcs">
                                        <span class="h6">
                                            500 Pcs
                                        </span>
                                    </label>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 d-flex align-items-center">
                                    <input class="form-check-input" type="radio" name="quantity_radio" value="1000" id="1000-pcs" required>
                                    <label class="form-check-label" for="1000-pcs">
                                        <span class="h6">
                                            1000 Pcs
                                        </span>
                                    </label>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 d-flex align-items-center">
                                    <input class="form-check-input" type="radio" name="quantity_radio" value="2000" id="2000-pcs" required>
                                    <label class="form-check-label" for="2000-pcs">
                                        <span class="h6">
                                            2000 Pcs
                                        </span>
                                    </label>
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 d-flex align-items-center">
                                    <input class="form-check-input unit_input" type="checkbox" id="custom-quantity-checkbox">
                                    <label class="form-check-label" for="custom-quantity">
                                        <span class="h6">
                                            Custom Quantity
                                        </span>
                                    </label>
                                </div>
                                <div class="col-12 col-md-4 align-items-center" id="custom-quantity-container" style="display: none;">
                                        <div class="input-group mb-3">
                                            <input class="form-control unit_input" type="number" name="quantity_radio" id="custom-quantity" value="1" 
                                                 placeholder="Custom Pcs" required aria-describedby="custom-quantity-addon">
                                            <span class="input-group-text" id="custom-quantity-addon">
                                                Pcs
                                            </span>
                                        </div>
                                    </div>
                            </div>
                            <!-- Hidden input for quantity -->
                            <input type="hidden" name="quantity" id="quantity">
                            <hr class="mb-4" />
                            <span class="h4 mb-3" ref="step3">
                                Step 3. Select Backing Type
                            </span>
                            <div class="row mb-3 mt-3 backing">
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="backing_type" name="backing" value="Heat Seal" id="heat-seal" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Heat Seal.webp')}}" class=" img-fluid" alt="Heat Seal" title="Heat Seal" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="heat-seal">
                                                    <span class="h5">
                                                        Heat Seal
                                                    </span>
                                                    <p>Patch that can be pasted on cloth by ironing.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="backing_type" name="backing" value="Non-Woven" id="non-woven" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Non Woven.webp')}}" class=" img-fluid" alt="Non-Woven" title="Non-Woven" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="non-woven">
                                                    <span class="h5">
                                                        Non-Woven
                                                    </span>
                                                    <p>Non-woven fibers backing that add stiffness to the badges so they don’t curl up.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="backing_type" name="backing" value="Velcro - Hook & Loop" id="velcro-hook-side" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Velcro hook nd loop.webp')}}" class=" img-fluid" alt="Velcro – Hook & Loop" title="Velcro – Hook & Loop" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="velcro-hook-side">
                                                    <span class="h5">
                                                        Velcro Hook & Loop
                                                    </span>
                                                    <p>Velcro backing provided with both Hook & Loop. Can be stitched/pasted.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="backing_type" name="backing" value="Plastic" id="plastic" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Plastic.webp')}}" class=" img-fluid" alt="Plastic" title="Plastic" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="plastic">
                                                    <span class="h5">
                                                        Plastic
                                                    </span>
                                                    <p>Thin layer of plastic to create supportive and neat finish. This can be sewed on any cloth.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="backing_type" name="backing" value="Sew On" id="sew-on" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Sew On.webp')}}" class=" img-fluid" alt="Sew On" title="Sew On" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="sew-on">
                                                    <span class="h5">
                                                        Sew On
                                                    </span>
                                                    <p>Simple backing can be stitched on cloth.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="backing_type" name="backing" value="Peel & Stick" id="peel-and-stick" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Peel and stick.webp')}}" class=" img-fluid" alt="Peel & Stick" title="Peel & Stick" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="peel-and-stick">
                                                    <span class="h5">
                                                        Peel-and-Stick
                                                    </span>
                                                    <p>A glue is pressed back overlaid with paper to be peeled off at the time of use.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr class="mb-4" />
                            <span class="h4" ref="step4">
                                Select Border Type
                            </span>
                            <div class="row mb-3 mt-3 backing">
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="border_type" name="border_type" value="Merrow" id="border-merrow" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Merrow border.webp')}}" class=" img-fluid" alt="Merrow" title="Merrow" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="border-merrow">
                                                    <span class="h5">
                                                        Merrow
                                                    </span>
                                                    <p>This Boarder wraps around the edges of entire patch and give the fuller embossed effect to the edges.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="border_type" name="border_type" value="Satin" id="border-satin" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Satin border.webp')}}" class=" img-fluid" alt="Satin" title="Satin" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="border-satin">
                                                    <span class="h5">
                                                        Satin
                                                    </span>
                                                    <p>It gives smooth and soft texture to the edges and its flat unlike merrow.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="border_type" name="border_type" value="Laser Cut" id="border-laser" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Laser Cut border.webp')}}" class=" img-fluid" alt="Laser Cut" title="Laser Cut" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="border-laser">
                                                    <span class="h5">
                                                        Laser Cut
                                                    </span>
                                                    <p>Its boarder less heat cut patch suitable for suitable for any type of patches specially for woven.</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr class="mb-4"/>
                            <span class="h4" ref="step5">
                                Select Thread
                            </span>
                            <div class="row mb-3 mt-3 backing">
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="thread_type" name="thread_type" value="Normal" id="thread-normal" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Normal thread.webp')}}" class=" img-fluid" alt="Normal" title="Normal" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="thread-normal">
                                                    <span class="h5">
                                                        Normal
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="thread_type" name="thread_type" value="Metallic" id="thread-metallic" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Metallic thread.webp')}}" class=" img-fluid" alt="Metallic" title="Metallic" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="thread-metallic">
                                                    <span class="h5">
                                                        Metallic
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" v-model.string="thread_type" name="thread_type" value="Madeira" id="thread-madeira" required>
                                        <div class="row align-items-center">
                                            <div class="col-6 col-md-12">
                                                <img src="{{asset('images/Madiera thread.webp')}}" class=" img-fluid" alt="Madeira" title="Madeira" loading="lazy" width="158" height="97">
                                            </div>
                                            <div class="col-6 col-md-12">
                                                <label class="form-check-label" for="thread-madeira">
                                                    <span class="h5">
                                                        Madeira
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <div class="row artwork mb-3 mt-5" ref="step6">
                                <div class="col-12 col-md-6">
                                    <label for="design-name">Design Name</label>
                                    <input type="text" v-model.string="design_name" name="design_name" placeholder="Design Name" class="form-control unit_input" id="design-name" required>
                                </div>
                                <div class="col-12 col-md-6 upload-art-work">
                                    <label for="artwork">File Attachment</label>
                                    <input type="file" class="form-control" id="artwork" name="file[]" ref="art_works" multiple >
                                    <div id="file-names" class="file-names"></div>
                                </div>
                                <div class="col-12 m-t-10">
                                    <label for="details">Details</label>
                                    <textarea class="form-control" v-model.string="details" name="details" id="details"></textarea>
                                </div>
                                <span class="h4 m-t-30">
                                    Account Details
                                </span>
                                <div class="col-12 col-md-6 m-t-10">
                                    <input type="text" v-model.string="name" class="form-control" name="name" placeholder="Full Name" required>
                                </div>
        
                                <div class="col-12 col-md-6 m-t-10">
                                    <input type="text" id="phone" name="phone" class="form-control @error('phone') error-field @enderror" placeholder="Phone Number" value="{{ old('phone') }}" />
                                    <div id="valid-msg" class="hidden font-bold text-black flex items-center">
                                        <span class="text-primary-one text-xl pt-2 ">
                                            <svg class="h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="48px" height="48px"><path fill="#c8e6c9" d="M44,24c0,11.045-8.955,20-20,20S4,35.045,4,24S12.955,4,24,4S44,12.955,44,24z"/><path fill="#4caf50" d="M34.586,14.586l-13.57,13.586l-5.602-5.586l-2.828,2.828l8.434,8.414l16.395-16.414L34.586,14.586z"/></svg>
                                        </span>
                                        <span class="pt-2">
                                            Valid Number
                                        </span>
                                    </div>
                                    <p id="error-msg" class="hidden text-red-500"></p>
                                        @error('phone')
                                            <span class="text-red-500">{{ $message }}</span>
                                        @enderror
                                    <input type="hidden" name="phone" id="phone2" />
                                </div>
                                <div class="col-12 col-md-6 m-t-10">
                                    <input type="email" v-model.string="email" class="form-control" name="email" placeholder="Email Address" required>
                                </div>
                                <div class="col-12 col-md-6 m-t-10">
                                    <input type="text" v-model.string="company" class="form-control" name="company" placeholder="Company Name" required>
                                </div>
                            </div>
                            <div class="row lead-time align-items-center">
                                <div class="col-12">
                                    <div class="form-checkbox">
                                        <input class="form-check-input" type="checkbox" name="non_refundable" value="Non Refundable" id="non-refundable" required>
                                        <label class="form-check-label" for="non-refundable">
                                            I agree once this design is approved, if the quote is accepted and an order is placed into production, this is non-refundable.
                                        </label>
                                    </div>
                                    <div class="form-checkbox">
                                        <input class="form-check-input" type="checkbox" name="t_c" value="I agree to the Terms & Conditions" id="terms-and-conditions" required>
                                        <label class="form-check-label" for="terms-and-conditions">
                                            I agree to the Terms & Conditions.
                                        </label>
                                    </div>
                                    <div class="form-checkbox">
                                        <input class="form-check-input" type="checkbox" name="privacy" value="I agree to the Cookies & Privacy Policies" id="privacy-policy" required>
                                        <label class="form-check-label" for="privacy-policy">
                                            I agree to the Cookies & Privacy Policies.
                                        </label>
                                    </div>
                                    @if(session('error'))
                                    <div class="mx-auto lg:mx-8 ">
                                        <p class="text-red-500 text-base">{{ session('error') }}</p>
                                    </div>
                                     @endif
                                    <div class="w-full">
                                    	<!-- Google Recaptcha -->
                                            <div class="g-recaptcha mt-4" data-sitekey={{config('services.recaptcha.key')}}></div>
                                    </div>
        
                                    <button id="submit" type="submit" class="order-btn text-white font-normal px-2 py-3 rounded-md mt-4" >Complete Quote</button>
                                    <br>
                                    <br>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="order-summery "style="margin-left: 1px; margin-right: 1px;">
                                <span class="text-secondary text-xl pb-3 font-bold">
                                    Order Summary
                                </span>
                                <br />
                                 <div class="row pt-3">
                                    <div class="col-6">
                                        <span>
                                            Service:
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="h6 " id="badges_type"></span>
                                    </div>
                                </div>
        
                                <div class="row">
                                    <div class="col-6">
                                        <span class="ord-process">
                                            Size:
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="ord-process text-end check2" id="unit_value">
                                            " x " Inch
                                            {{-- {{ height }}" x {{ width }}" {{ unit  }} --}}
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="ord-process">
                                            Embroidery Coverage :
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="ord-process text-end" id="coverage_value">
                                            {{-- {{ coverage }} --}}
                                        </span>
                                    </div>
                                </div>
                                <hr />
                                <span class="h6">
                                    Further Options:
                                </span>
                                <div class="row">
                                    <div class="col-6">
                                        <span class="ord-process">
                                            Backing :
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="ord-process text-end" id="backing_type_value">
                                            {{-- {{ backing_type }} --}}
                                        </span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <span class="ord-process">
                                            Border Type :
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="ord-process text-end" id="border_type_value">
                                            {{-- {{ border_type }} --}}
                                        </span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <span class="ord-process">
                                            Thread Type :
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="ord-process text-end" id="thread_type_value">
                                            {{-- {{ thread_type }} --}}
                                        </span>
                                    </div>
                                </div>
                                <hr />
                                <span class="h6">
                                    Details, Artwork & Delivery :
                                </span>
                                <div class="row">
                                    <div class="col-6">
                                        <span class="ord-process">
                                            Design Name :
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="ord-process text-end" id="design_name">
                                            {{-- {{ design_name }} --}}
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="ord-process">
                                            Delivery :
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="ord-process text-end" id="delivery_value">
                                            {{-- {{ delivery }} --}}
                                        </span>
                                    </div>
                                </div>
                                <hr />
                                <div class="row">
                                    <div class="col-6">
                                        <span class="ord-process">
                                            Quantity :
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <span class="ord-process text-end" id="quantity_value">
                                            Pcs
                                            {{-- {{ quantity }} Pcs --}}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        
        </div>
    </section>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const quantityRadios = document.querySelectorAll('input[name="quantity_radio"]');
            const customQuantityCheckbox = document.getElementById('custom-quantity-checkbox');
            const customQuantityContainer = document.getElementById('custom-quantity-container');
            const customQuantityInput = document.getElementById('custom-quantity');
            const hiddenQuantityInput = document.getElementById('quantity');
        
            // Event listener for radio buttons
            quantityRadios.forEach(function (radio) {
                radio.addEventListener('change', function () {
                    if (radio.checked) {
                        customQuantityContainer.style.display = 'none';
                        customQuantityCheckbox.checked = false;
                        hiddenQuantityInput.value = radio.value;
                    }
                });
            });

            // Event listener for custom quantity checkbox
            customQuantityCheckbox.addEventListener('change', function () {
                if (customQuantityCheckbox.checked) {
                    customQuantityContainer.style.display = 'block';
                    hiddenQuantityInput.value = customQuantityInput.value;
                    quantityRadios.forEach(function (radio) {
                        radio.checked = false;
                        radio.required = false;
                    });
                } else {
                    customQuantityContainer.style.display = 'none';
                    hiddenQuantityInput.value = '';
                }
            });
        
            // Event listener for custom quantity input
            customQuantityInput.addEventListener('input', function () {
                if (customQuantityCheckbox.checked) {
                    hiddenQuantityInput.value = customQuantityInput.value;
                }
            });
        });
    </script>
@push('free-instant-quote')
<script data-cfasync="false" src="cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
<script src="{{asset('js/order3c67.js')}}" rel="prefetch" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>

<script>

    let width    = '';
    let height   = '';
    let service  = '';
    let delivery = '';
    let coverage = '';
    let name     = '';
    let email    = '';
    let phone_no = '';
    $(document).ready(function(){
        // Function to update the displayed quantity value
        function updateQuantityValue() {
            var quantity = $('input[name="quantity_radio"]:checked').val();
            var customQuantityChecked = $('#custom-quantity-checkbox').is(':checked');
            var customQuantityValue = $('#custom-quantity').val();
    
            if (customQuantityChecked && customQuantityValue) {
                $("#quantity_value").html(customQuantityValue + " Pcs");
            } else if (quantity) {
                $("#quantity_value").html(quantity + " Pcs");
            } else {
                $("#quantity_value").html("No quantity selected");
            }
        }
    
        // Event listener for changes to the custom quantity input
        $('#custom-quantity').on('keyup', function() {
            updateQuantityValue();
        });
        
          // Event listener for the custom quantity checkbox
        $('#custom-quantity-checkbox').change(function() {
            if ($(this).is(':checked')) {
                $('#custom-quantity-container').show();
                $('input[name="quantity_radio"]').prop('checked', false);
            } else {
                $('#custom-quantity-container').hide();
                $('#custom-quantity').val(''); // Clear the custom quantity input
            }
            updateQuantityValue();
        });
    
        // Event listener for radio buttons
        $('input[name="quantity_radio"]').change(function() {
            $('#custom-quantity-checkbox').prop('checked', false);
            $('#custom-quantity-container').hide();
            updateQuantityValue();
        });
        
        $(".form-check-input").click(function() {
            var badges_type = $('input[name="patch_type"]:checked').val();
            var delivery = $('input[name="delivery"]:checked').val();
            var coverage = $('input[name="coverage"]:checked').val();
            var backing_type = $('input[name="backing"]:checked').val();
            var border_type = $('input[name="border_type"]:checked').val();
            var thread_type = $('input[name="thread_type"]:checked').val();
            
             updateQuantityValue();
            
            $("#badges_type").html(badges_type);
            $("#delivery_value").html(delivery);
            $("#coverage_value").html(coverage);
            $("#backing_type_value").html(backing_type);
            $("#border_type_value").html(border_type);
            $("#thread_type_value").html(thread_type);
        });
    });
    $(document).ready(function(){
        
        $(".unit_input").on('keyup change',function(){
            var width = $("#width").val();
            var height = $("#height").val();
            var unit = $("#unit").val();
            var design_name = $("#design-name").val();
            $("#unit_value").html(width + '" x "' + height + " " + unit);
            $("#design_name").html(design_name);
        });
    });
</script>

@endpush

@endsection
<!-- Success Modal -->
@section('scripts')
    {{-- intl Tel Input JS --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
    <script>
         $(document).ready(function() {
            const phone = document.querySelector("#phone");
        
            var errorMsg = document.querySelector("#error-msg"),
                validMsg = document.querySelector("#valid-msg");

            // here, the index maps to the error code returned from getValidationError - see readme
            var errorMap = [
                "Invalid number",
                "Invalid country code",
                "Too short",
                "Too long",
                "Invalid number",
            ];

            // initialise plugin
            const phoneInput = window.intlTelInput(phone, {
                preferredCountries: ["us"],
                separateDialCode: true,
                dropdownContainer: document.body,
                customPlaceholder: function(
                    selectedCountryPlaceholder,
                    selectedCountryData
                ) {
                    return "e.g. " + selectedCountryPlaceholder;
                },
                initialCountry: "us",
                geoIpLookup: function(callback) {
                    $.get(
                        "https://ipinfo.io/103.244.175.33?token=1fb4fdd88d0fa0",
                        function() {},
                        "jsonp"
                    ).always(function(resp) {
                        var countryCode =
                            resp && resp.country ? resp.country : "us";
                        // success(countryCode);
                        callback(countryCode);
                    });
                },
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
            });

            var submit = $("#order_form").find(":submit");

            var reset = function() {
                phone.classList.remove("error");
                phone.classList.remove("error-field");
                errorMsg.innerHTML = "";
                errorMsg.classList.add("hidden");
                validMsg.classList.add("hidden");
                submit.attr("disabled", true);
                submit.addClass("btn-disabled");
            };

            // on blur: validate
            phone.addEventListener("blur", function() {
                reset();
                if (phone.value.trim()) {
                    if (phoneInput.isValidNumber()) {
                        validMsg.classList.remove("hidden");
                        submit.attr("disabled", false);
                        submit.removeClass("btn-disabled");
                        submit.removeClass("cursor-not-allowed");
                    } else {
                        submit.addClass("cursor-not-allowed");
                        phone.classList.add("error");
                        phone.classList.add("error-field");
                        var errorCode = phoneInput.getValidationError();
                        errorMsg.innerHTML = errorMap[errorCode];
                        errorMsg.classList.remove("hidden");
                    }
                }
            });

            // on keyup / change flag: reset
            phone.addEventListener("change", reset);
            phone.addEventListener("keyup", reset);

            $("#order_form").submit(function() {
                $("#order_form").find(":submit").attr("disabled", true);
                $("#submit").html("Submiting...");
                const phoneNumber = phoneInput.getNumber();
                // alert(phoneNumber);
                $("#phone2").val(phoneNumber);
                return true;
            });
        });
    </script>
    <!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    // ✅ Swiper initialization
    const swiper = new Swiper(".mySwiper", {
      slidesPerView: 6,
      spaceBetween: 20,
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
      breakpoints: {
        320: { slidesPerView: 1 },
        640: { slidesPerView: 3 },
        768: { slidesPerView: 4 },
        1024: { slidesPerView: 5 },
        1280: { slidesPerView: 6 }
      }
    });

    // ✅ Make selectPatch globally accessible
    window.selectPatch = function (el) {
      const radio = el.querySelector('input[type="radio"]');
      if (!radio) return;

      radio.checked = true;
      radio.dispatchEvent(new Event('change', { bubbles: true }));

      if (window.app && typeof window.app.service !== 'undefined') {
        window.app.service = radio.value;
      }

      document.querySelectorAll('.swiper-slide .selectedPatch')
        .forEach(p => p.classList.remove('selectedPatch'));

      el.querySelector('div').classList.add('selectedPatch');
    };
  });
</script>


@endsection
      