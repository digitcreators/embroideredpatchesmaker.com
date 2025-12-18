@extends('include.main')
@section('title' , 'Get Custom Safety Pins at Discounted Prices from Top Supplier')
@section('description' , 'Choose Embroidered Patches Maker to get affordable custom safety pins with unmatched quality. We provide expert design support with timely delivery.
')
@section('meta_keywords'  , 'Custom Safety Pins')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/safety-pins-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
     Choose Embroidered Patches Maker to Get <span class="c-text">Custom Safety Pins</span> in Every Style
    </h1>
    <p class="ml-4 mt-3">
     Embroidered Patches Maker is a trustworthy manufacturer of personalized safety pins. Our company has been providing top-quality safety pins across the nation for over a decade. You can request any style of pins, and we will cater to it, providing the best solutions at an affordable price for every order. 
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
      <a href="{{route('get-quote')}}" class="btn-order">Place Your Order Now!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/safety-pins-header.webp') }}" 
         alt="Custom Safety Pins" title="Custom Safety Pins"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">High Quality Safety Pins We Made</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/pin-img1.webp')}}"
          alt="Safety Pins"
          title="Safety Pins"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/pin-img2.webp')}}"
          alt="Safety Pins"
          title="Safety Pins"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/pin-img3.webp')}}"
          alt="Safety Pins"
          title="Safety Pins"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/pin-img4.webp')}}"
          alt="Safety Pins"
          title="Safety Pins"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/pin-img5.webp')}}"
          alt="Safety Pins"
          title="Safety Pins"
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
        Affordable Safety Pins at Wholesale Price Without Compromising Quality</h2>
        <p class="text-base text-black">
        Creating affordable safety pins is our mission at Embroidered Patches Maker. You will find us the cheapest safety pin manufacturer if you compare our pricing with any of our competitors in the market. You can place a bulk order and expect to receive a further discounted price, as for large orders, the cost of each unit is further reduced. We not only accept bulk orders but also cater to small order requests, providing easy access to our services. We ensure to provide a reasonable price quote for small quantity orders. You can mention your requirements, and our team will evaluate them to offer a price quote that won't be heavy on your pockets.
        </p>
        <p class="text-base text-black my-2">
        Our custom safety pins are specifically crafted with quality in mind. With affordability, we also give you the relief of quality, to ensure you have the best product. We cater to a wide variety of styles, and our offerings go beyond standard safety pins. We offer unlimited customization options with it, so you can personalize it as per your choice. You can check out our previous samples to have an idea of the varieties we have handled. Every order is handled with great care, and with our fast and friendly service, you will get exactly what you want. You can also reach out to us for <a href="{{route('hard-enamel-pins')}}" class="link-stiling" bis_skin_checked="1">hard enamel</a> and <a href="{{route('soft-enamel-pins')}}" class="link-stiling" bis_skin_checked="1">soft enamel pins</a> 
        </p>
       </div>
            <div class="" bis_skin_checked="1">
                <img src="{{asset('images/safety-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Leading Back Patches" title="Leading Back Patches">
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
                <img src="{{asset('images/safety-patches2.webp')}}" alt="Back Patches Makers" title="Back Patches Makers" class="mx-auto w-[600px] mt-8">
            </div>
    <div bis_skin_checked="1">
        <h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
        Follow Our Simple Process To Place Your Order of Metal Safety Pins</h2>
        <p class="text-base text-black">
        We make it easy for you to order your next product online. With our fast services, you can get your product in no time at all. Our team has been helping customers for years, and we are experts in the business. We work with a client-centric approach to ensure you get quality services with utmost satisfaction and convenience. Our order placement process is as easy as a few clicks. All we need from you is the quantity size. For custom safety pins, you can mention other requirements, and our team will get back to you to further discuss the details. 
        </p>
        <p class="text-base text-black my-2">
        After that, our team will start working on the project. If you want urgent delivery, you can mention it, and our production team will immediately get into the production process without any delays. We don't charge additional costs for rush delivery and ensure you receive your order even before the agreed timeframe. Each order from our production team is further inspected by our quality control team. It is to ensure that the order meets the client's requirements and our quality standards. Our convenient services are not limited to safety pins, as we also provide <a href="{{route('printed-metal-pins')}}" class="link-stiling" bis_skin_checked="1">printed metal pins</a> and <a href="{{route('die-struck-pins')}}" class="link-stiling" bis_skin_checked="1">die-struck pins</a>, ensuring ease at every step.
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
       Digitize Your Safety Pins Custom Design Exactly the Way You Imagine 
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-safety.webp')}}"
          alt="Digitize Your Safety Pins"
          title="Digitize Your Safety Pins"
          loading="lazy"
          class="w-full h-auto rounded"
          width="580"
          height="391"
        />
      </div>

      <div class="w-full flex flex-col justify-center space-y-6 text-white p-4 text-sm mt-6">
        <div>
          <span class="text-lg font-semibold block mb-5">1. Durable Metal Finish That Ensures Long-Lasting Use</span>
          <p class="mt-2">
            Durability is the key when it comes to custom safety pins. That's why we only use premium quality material to ensure that pins don't bend over time. 
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Custom Shapes Designed for Function & Appeal</span>
          <p class="mt-2">
            We go beyond standard pins as we offer unlimited customization options. You can choose any unique shape, and our experts will get those to you exactly as you wanted.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Personalization Options for Stronger Brand Identity</span>
          <p class="mt-2">
            You can even turn the safety pins into promotional tools. You can add your brand colors or text and personalize them to attract attention.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Lightweight Yet Secure for Comfortable Daily Wear</span>
          <p class="mt-2">
            We produce safety pins sets that are light yet strong. They are ideal for daily wear on clothing and accessories as they won’t damage fabric. 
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
          <img src="{{asset('images/safety-testimonial1.webp')}}" loading="lazy" alt="Merry Snyder" title="Merry Snyder">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Merry Snyder</h4>
          <p class="">
            “The team far exceeded my expectations and created small safety pins just as I wanted. The finishing is perfect without rough edges, and they are very comfortable to wear. I have sold a huge amount of them, and I am ready to try out their large safety pins as well. ”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/safety-testimonial2.webp')}}" loading="lazy" alt="Suzanne Keth" title="Suzanne Keth">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Suzanne Keth</h4>
          <p class="">
            "I am very satisfied with the services they provide, from start to finish. You simply need to follow a straightforward ordering process to receive the finest quality safety pins in the end. I ordered bulk safety pins from them for selling and have sold each item. My customers really appreciate the lightweight colored safety pins. ”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/safety-testimonial3.webp')}}" loading="lazy" alt="Jodean Cooper" title="Jodean Cooper">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Jodean Cooper</h4>
          <p class="">
            “I have been struggling to find a manufacturer to place a bulk order of safety pins with heads. I found Embroidered Patches Maker to be the most reliable, as they ensured I got the best from them. I told them about the design, which was quite unique, and they easily understood how to bring it to life. With some minor revisions, they delivered the pins, and they are perfect.”
          </p>
          
        </div>
       </div>
    </div>   
    <div class="mb-6 mx-2 block justify-center flex gap-2">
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
        Interested in learning more about our services? Feel free to reach out to us anytime to purchase safety pins or place your order to receive the finest quality products from us.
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
        src="{{ asset('images/safety-pins-cta.webp') }}" 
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