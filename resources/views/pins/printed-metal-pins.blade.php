@extends('include.main')
@section('title' , 'Choose Custom Metal Pins with Premium Quality & Fast Delivery')
@section('description' , 'Get the best custom printed metal pins from our experts at Embroidered Patches Maker. Expect to get solutions at affordable prices with timely delivery.
')
@section('meta_keywords'  , 'Custom Metal Pins')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/printed-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
     Premium <span class="c-text">Custom Metal Pins</span> Crafted with Decades of Expertise
    </h1>
    <p class="ml-4 mt-3">
     Embroidered Patches Maker is a professional printed metal pins manufacturer with over a decade of experience. We have been in the production business for a long time and have a complete set of production equipment to craft custom metal pins. Our principle is to offer a reasonable price with premium quality and prompt delivery. 
    </p>

    <div class="flex items-center space-x-2 mt-5 ml-2">
      <span class="hidden">5</span>
      <div class="flex items-center bg-gradient-to-r from-orange-500 to-gray-500">
        @for ($i = 0; $i < 5; $i++)
          <svg class="w-6 h-6 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path d="M12 .587l3.668 7.568 8.332 1.151-6.065 5.89 1.431 8.252-7.366-3.868-7.366 3.868 1.431-8.252-6.065-5.89 8.332-1.151z"/>
          </svg>
        @endfor
      </div>
      <span class="text-white">Excellent</span>
      <span class="text-white">10,000+ Reviews</span>
    </div>

    <div class="mt-5 mx-2 block lg:flex gap-2">
      <a href="{{route('get-quote')}}" class="btn-order">Order Now!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/printed-header.webp') }}" 
         alt="Premium Custom Metal Pins" title="Premium Custom Metal Pins"
         class="rounded-lg  object-cover">
  </div>

</div>

    		</div>
		</div>
    </div>
</div>
	</div>
  </div>
  @include('include.free-shipping')
  <div id="leatherpatches_05-7-3" class="flex flex-col p-6 bg-white rounded-lg py-10">
  <div class="flex items-center justify-between mb-4 lg:px-28">
    <h3 class="text-2xl font-bold text-black text-center mb-4">Premium Quality Printed Metal Pins We Made</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/metal-img1.webp')}}"
          alt="Printed Metal Pins"
          title="Printed Metal Pins"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/metal-img2.webp')}}"
          alt="Printed Metal Pins"
          title="Printed Metal Pins"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/metal-img3.webp')}}"
          alt="Printed Metal Pins"
          title="Printed Metal Pins"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/metal-img4.webp')}}"
          alt="Printed Metal Pins"
          title="Printed Metal Pins"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/metal-img5.webp')}}"
          alt="Printed Metal Pins"
          title="Printed Metal Pins"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>
    </div>
  </div>
</div>

<section class="overflow-hidden mb-4">
<div class="container px-5 mx-auto" bis_skin_checked="1">
    <div class="mx-4 lg:mx-12" bis_skin_checked="1">
    <div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-x-8 align-items-center" style=" align-items: center;" bis_skin_checked="1">
    <div bis_skin_checked="1">
    <h2 class=" text-2xl   text-red-600 mb-6 font-bold uppercase">
        Achieve Endless Customization with Our Durable Cheap Printed Metal Pins</h2>
        <p class="text-base text-black">
        The possibilities are endless with printed metal pins, but sometimes high prices stop creators from bringing their custom designs to life. That's why we are offering our services at affordable prices to bring your vision to life. At Embriodered Patches Maker, we make it easy to customize pins, and with great production capabilities, we can handle any order. We accept orders of small batches of unique personalized printed metal pins as well as orders of thousands of metal pins at a time. We promise that the price quote we will offer will provide you with relief, as we quote prices that won't be heavy on your pockets. 
        </p>
        <p class="text-base text-black my-2">
        Our affordability has nothing to do with quality since we use high-quality material to give each pin the long life it deserves. Our custom-printed metal pins are great-looking and made to last. You can create your own metal pins as we offer full customization options with material and design. Whether you are looking for vintage-inspired pins or printed metal promotional pins, we can handle any order request. With every order, you will receive unlimited design options, and we ensure that the final product is exactly what you are looking for. We also provide customization options for <a href="{{route('die-struck-pins')}}" class="link-stiling" bis_skin_checked="1">die-struck pins</a> and <a href="{{route('soft-enamel-pins')}}" class="link-stiling" bis_skin_checked="1">soft enamel pins</a>.
        </p>
       </div>
            <div class="" bis_skin_checked="1">
                <img src="{{asset('images/printed-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Leading Back Patches" title="Leading Back Patches">
            </div>
        </div>
    </div>
</div>
</section>
<section class="overflow-hidden mb-4">
<div class="container px-5 mx-auto py-8" bis_skin_checked="1">
    <div class="mx-4 lg:mx-12" bis_skin_checked="1">
        <div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-x-8" bis_skin_checked="1">
            <div class="order-last lg:order-first" bis_skin_checked="1">
                <img src="{{asset('images/printed-patches2.webp')}}" alt="Back Patches Makers" title="Back Patches Makers" class="mx-auto w-[600px] mt-8">
            </div>
    <div bis_skin_checked="1">
        <h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
        Choose Embroidered Patches Maker for Custom Metal Pins with Maximum Benefits</h2>
        <p class="text-base text-black">
        At Embriodered Patches Maker, we aim for excellent service and ensure we leave our customers satisfied. That is why we are offering maximum benefits that are unmatched and you won't find anywhere else. Nobody offers a better combination of low prices and low minimums than we do. We have a high success rate in delivering excellent services with high ratings from our customers. We offer you the benefit of flash delivery, offering rush services at standard pricing. We don't charge extra, as we have ensured a transparent process that prioritizes your convenience without any hidden prices. You can count on our reliable services that experts provide with a client-centric approach. 
        </p>
        <p class="text-base text-black my-2">
        We also provide the benefit of 24/7 support. Our experts are always available to provide guidance at every step. They will keep you updated on the task progress and cater to revision requests. They let you stay ahead of the curve with the best custom printed metal pins USA. We ensure our clients get the maximum value of their investment. Our value-laden services are not limited to printed metal pins, as we also provide <a href="{{route('safety-pins')}}" class="link-stiling" bis_skin_checked="1">safety pins</a> and <a href="{{route('hard-enamel-pins')}}" class="link-stiling" bis_skin_checked="1">hard enamel pins</a>, and custom services with maximum benefits.
        </p>
    </div>
        </div>
    </div>
</div>
</section>
	
 @include('include.counter-3')

 @include('include.featured-section')


<section class="py-12 bg-section">
  <div class="mx-auto px-4">
    <div class="flex flex-col items-center text-center text-white">
      <h2 class="text-3xl font-bold ">
       Digitize Your Printed Metal Pins Custom Design Exactly the Way You Imagine 
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-printedmetal.webp')}}"
          alt="Digitize Your Printed Metal Pins"
          title="Digitize Your Printed Metal Pins"
          loading="lazy"
          class="w-full h-auto rounded"
          width="580"
          height="391"
        />
      </div>

      <div class="w-full flex flex-col justify-center space-y-6 text-white p-4 text-sm mt-6">
        <div>
          <span class="text-lg font-semibold block mb-5">1. Durable Print That Resists Wear and Tear</span>
          <p class="mt-2">
            Our printed metal pins are built to last. We use specialized ink in the printing process that adheres firmly to the metal surface, making it resistant to any damage. 
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Fine Details Captured with High Precision</span>
          <p class="mt-2">
            Our custom printed metal patches allow for intricate detailing. We handle complex illustrations, ensuring every line appears crisp. This is ideal for businesses seeking accurate reproductions of their designs. 
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Sleek, Professional Appearance for Premium Branding</span>
          <p class="mt-2">
            Our printed metal patches exude sophistication and are perfect for gifts and labels. They have a polished look that elevates your brand image and reflects our commitment to quality. 
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Unlimited Color Possibilities for Bold Designs</span>
          <p class="mt-2">
            We offer unlimited color customization with printed metal patches. You can bring your logos and imagery to life with excellent clarity. It opens endless creative options, ensuring your patch is unique.
            </p>
        </div>

        <div class="mt-6">
       <a href="{{route('get-quote')}}" class="btn-order">Order Custom Patches Online!
        <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
        </a>
        </div>
      </div>
    </div>
  </div>
</section>





<div>
<h3 class="text-3xl font-bold text-red-600 text-center pt-6">
  Customer Endorsements <span class="text-red-500">That Prove Our</span> Patch Perfection
</h3>
</div>
 <div class="carousel mt-4">
    <!--  <div class="carousel-controls">-->
    <!--  <span class="carousel-control" onclick="$('.carousel').carousel('prev')">❮</span>-->
    <!--  <span class="carousel-control" onclick="$('.carousel').carousel('next')">❯</span>-->
    <!--</div>-->
        <div class="carousel-item">
          <img src="{{asset('images/pin-testimonial1.webp')}}" loading="lazy" alt="Lisa Ann" title="Lisa Ann">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Lisa Ann</h4>
          <p class="">
            “I received my printed metal pins bulk order, and my team just loves them. Thank you for working on our project with such dedication. The team was very patient with our revision requests and worked with us to make the changes. Without them, we would not be able to bring our design to life, which was pretty complicated. ”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/pin-testimonial2.webp')}}" loading="lazy" alt="Steve Roy" title="Steve Roy">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Steve Roy</h4>
          <p class="">
            "I am so impressed with the lovely product I received from Embroidered Patches Maker. They catered to our small quantity request and provided printed metal pins at wholesale price. The pins are gorgeous, and they reached us right on time. ”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/pin-testimonial3.webp')}}" loading="lazy" alt="Morrow James" title="Morrow James">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Morrow James</h4>
          <p class="">
            “Received my package today, and I am really happy with the full-color printed metal pins. It looks just like the final draft I approved, and I extend my thanks to the graphics team, which was amazing. I will be contacting the team regarding my other projects that have been pending for a long time.”
          </p>
          
        </div>
       </div>
    </div>   
    <div class="mb-6 mx-2 block justify-center lg:flex gap-2">
        <a href="{{route('reviews')}}" class="bg-btn  p-2 leading-[21px] cursor-pointer font-bold ">
           Read All Reviews
          </a>
    </div>

<div class="cta-sec relative overflow-hidden ">
  <div class="container mx-aauto px-6 lg:px-28 grid grid-cols-1 lg:grid-cols-2 items-center gap-10 lg:gap-20 relative z-10">
    
    <!-- Left content -->
    <div class="lg:pl-8 mt-5 lg:mt-0 items-center">
      <h2 class="text-3xl font-bold mb-4 text-white">Contact Us</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
        Creating custom printed metal pins has never been easier when you choose to order them from Embroidered Patches Maker. Let us know the requirements, and expect to receive the best quality services from us.
      </p>
      <div class="mt-6">
        <a href="{{ route('get-quote') }}" class="btn-order inline-flex items-center gap-2">
          Order Now
          <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
        </a>
      </div>
    </div>

    <!-- Right image -->
    <div class="flex md:justify-end justify-center items-center">
      <img 
        src="{{ asset('images/printed-cta.webp') }}" 
        alt="Contact Us" title="Contact Us"
        loading="lazy" 
        width="315px"
        height="315px"
        class="max-w-md object-contain object-right"
      />
    </div>

  </div>
</div>




@endsection