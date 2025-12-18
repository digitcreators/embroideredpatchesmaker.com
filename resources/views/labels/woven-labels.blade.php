@extends('include.main')
@section('title' , 'Premium Custom Woven Labels for Your Brand Identity')
@section('description' , 'Get top-quality custom woven labels for your brand from Embroidered Patches Maker. We offer best solutions to elevate your branding with precision and style.
')
@section('meta_keywords'  , 'Custom Woven Labels')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/wl-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-3xl font-semibold mb-4 ml-4">
      Create a Lasting Impression with Our Affordable <span class="c-text">Custom Woven Labels</span>
    </h1>
    <p class="ml-4 mt-3">
        Elevate your brand with fully customizable woven labels. Make a statement with our custom patches available in every shape to complement your style. We have been providing high-quality solutions to thousands of clients for over a decade. We have a large number of satisfied clients who trust us for custom woven labels in USA, and we never fail to impress them.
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
      <a href="{{route('get-quote')}}" class="btn-order">Get Our Services Now!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/wl-header.webp') }}" 
         alt="Affordable Custom Woven Labels" title="Affordable Custom Woven Labels"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">High Quality Woven Labels We Made</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded ">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/wl-img1.webp')}}"
          alt="Woven Labels"
          title="Woven Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/wl-img2.webp')}}"
          alt="Woven Labels"
          title="Woven Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/wl-img3.webp')}}"
          alt="Woven Labels"
          title="Woven Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/wl-img4.webp')}}"
          alt="Woven Labels"
          title="Woven Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/wl-img5.webp')}}"
          alt="Woven Labels"
          title="Woven Labels"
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
        Explore a Wide Range of Customizable Woven Labels </h2>
        <p class="text-base text-black">
        Producing custom woven labels requires a combination of manufacturing experience. Our USA-based team takes pride in understanding this need and providing the best solutions. We understand the small details and specific requirements of your project. Our dedicated team is always available to discuss your design. Our team is fully equipped to provide comprehensive services covering everything from creating the design to turning it into a perfect woven label. We provide graphic artwork services, and we have designers available if you haven't decided on the design. Let us know your requirements, and our designers will bring your vision to life. 
        </p>
        <p class="text-base text-black my-2">
        When you place your order to receive personalized woven labels, your order is assigned to a dedicated representative who will serve you with proper guidance at every step. You can browse through our samples to have an idea of our work. We cater to every need related to woven labels, so you can rest assured you won't need to look anywhere. You can choose from traditional sew-on fabric labels or iron-on labels. No matter what fabric label you select, you can expect industry-leading custom labels that reﬂect the high quality of your brand. You can also get quality <a href="{{route('woven-cotton-labels')}}" class="link-stiling" bis_skin_checked="1">woven cotton labels</a> and <a href="{{route('woven-ribbon')}}" class="link-stiling" bis_skin_checked="1">Woven Ribbon</a> from us.
        </p>
       </div>
            <div class="" bis_skin_checked="1">
                <img src="{{asset('images/wl-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Customizable Woven Labels" title="Customizable Woven Labels">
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
                <img src="{{asset('images/wl-patches2.webp')}}" alt="Custom Woven Labels" title="Custom Woven Labels" class="mx-auto w-[600px] mt-8">
            </div>
    <div bis_skin_checked="1">
        <h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
        Get Cheap Custom Woven Labels Without Any Compromise on Quality</h2>
        <p class="text-base text-black">
        If your search for custom woven labels low minimum is not leading you anywhere, take a pause, as you are in the right place. We understand that branding is essential for startups as well as established brands. That is why we are providing premium woven labels at cheap prices.  We handle bulk custom woven labels as well as small batch requests with a low minimum to support businesses of all sizes. Regardless of the size of your order, we promise the prices won't strain your budget. Our affordable pricing never comes with a compromise on quality. We have earned the reputation of the best custom labels manufacturers USA for maintaining quality in every order.
        </p>
        <p class="text-base text-black my-2">
        With our experts by your side, you can expect to receive woven labels with crisp detailing and vibrant colors. We use quality materials to ensure the labels are not only appealing but also durable. Our woven label patches are crafted to maintain their texture even after several washes. With us, you are getting the benefit of quality at competitive pricing. We also ensure quality alongside affordability for our services, including <a href="{{route('screen-printed-labels')}}" class="link-stiling" bis_skin_checked="1">screen-printed labels</a>, <a href="{{route('tpu-labels')}}" class="link-stiling" bis_skin_checked="1">TPU labels</a>, and many more.
        </p>
    </div>
        </div>
    </div>
</div>
</section>
	
 @include('include.counter-1')

 @include('include.featured-section')


<section class="py-12 bg-section">
  <div class="mx-auto px-4">
    <div class="flex flex-col items-center text-center text-white">
      <h2 class="text-3xl font-bold ">
       Digitize Your Woven Labels Exactly the Way You Imagine
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-wl.webp')}}"
          alt="Digitize Your Woven Labels"
          title="Digitize Your Woven Labels"
          loading="lazy"
          class="w-full h-auto rounded"
          width="580"
          height="391"
        />
      </div>

      <div class="w-full flex flex-col justify-center space-y-6 text-white p-4 text-sm mt-6">
        <div>
          <span class="text-lg font-semibold block mb-5">1. Superior Craftsmanship for Flawless Custom Woven Labels</span>
          <p class="mt-2">
            We utilize precision weaving techniques to ensure the details are sharp. Every thread is carefully selected to provide durability and a premium texture.
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Unmatched Quality Control for Every Label We Create</span>
          <p class="mt-2">
            We provide comprehensive services covering everything related to woven labels, ensuring quality at every step. We make sure your labels stay flawless with perfect stitching.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Designed for Durability, Softness & Visual Impact</span>
          <p class="mt-2">
            Our designs combine strength and flexibility to provide a luxurious feel. We maintain high durability to ensure the fabric texture remains intact even when exposed to frequent washing.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Custom Precision Personalized to Your Branding Needs</span>
          <p class="mt-2">
            Our team customizes every aspect of your design to ensure it truly reflects your brand. We use fine techniques that guarantee flawless designs that reflect perfection.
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
          <img src="{{asset('images/wl-testimonial3.webp')}}" loading="lazy" alt="Ben Sawyer" title="Ben Sawyer">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Ben Sawyer</h4>
          <p class="">
            “I received fantastic service from Embroidered Patches Maker. They made the process super easy. I placed an order for custom woven labels for clothing, and what I received from them was the best. ”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/wl-testimonial2.webp')}}" loading="lazy" alt="Sarah Webb" title="Sarah Webb">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Sarah Webb</h4>
          <p class="">
            “I have been looking for woven label service providers for years who will handle my small orders. I finally found Embroidered Patches Maker, and I am so grateful for their services. I usually require a small number of woven label patches, and the team always accepts my order. ”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/wl-testimonial-3.webp')}}" loading="lazy" alt="Jack Hanson" title="Jack Hanson">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Jack Hanson</h4>
          <p class="">
            “The quality of the woven labels I received is excellent. I am very satisfied with the service these professionals have provided. Their customer support is always there for help. They handled my bulk order of iron-on woven labels exactly as I needed. The quality is unmatched, and I can tell the team knows what they are doing.”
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
        Wind up your search for custom woven labels made in USA and reach out to our experts today to discuss your unique branding needs. Our experts are always at your service with the aim of bringing your vision to life.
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
        src="{{ asset('images/wl-cta.webp') }}" 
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