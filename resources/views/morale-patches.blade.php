@extends('include.main')
@section('title' , 'Top-Quality Custom Morale Patches for Any Style')
@section('description' , 'Express yourself with custom morale patches that bring attitude to your gear. Durable, bold, and perfect for any mission or message. Design yours today!
')
@section('meta_keywords'  , 'Custom Morale Patches')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/morale-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <!-- LEFT SIDE CONTENT -->
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Stick Strong and Look Sharp with Our <span class="c-text">Custom Morale Patches</span>
    </h1>
    <p class="ml-4 mt-3">
      Get cool, lasting custom morale patches that show the world who you are. Our patches are designed to stick and look great. We use high-quality materials and meticulous craftsmanship to create wearable memories that you'll be proud to show off. Let’s create something that is bold, meaningful, and 100% you!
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
      <a href="{{route('get-quote')}}" class="btn-order">Hire a Morale Patch Designer!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/morale-header.webp') }}" 
         alt="Custom Morale Patches" title="Custom Morale Patches"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Check Out Our Mind-Blowing Morale Patches That Hit Harder Than a Hashtag</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded ">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/morale-img1.webp')}}"
          alt="Morale patches"
          title="Morale patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/morale-img2.webp')}}"
          alt="Morale patches"
          title="Morale patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/morale-img3.webp')}}"
          alt="Morale patches"
          title="Morale patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/morale-img4.webp')}}"
          alt="Morale patches"
          title="Morale patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/morale-img5.webp')}}"
          alt="Morale patches"
          title="Morale patches"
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
              Show Your True Colors with Our Custom Morale Patches </h2>
              <p class="text-base text-black">
                Are you looking for good-quality morale patches that are durable? Then you don't need to look further anymore. We create custom morale patches that look great on bags, jackets, and other clothing items. Whether you need tactical morale patches, woven morale patches, or custom embroidered morale patches, we design them all. 
              </p>
              <p class="text-base text-black my-2">
                Moreover, when you work with us, you get complete creative control in designing your morale patch. Our morale patch maker will take your design ideas into consideration. Even if you have a rough concept in your mind, share it with them. They will help you refine it and guide you through the process. We will help you select colors, text, shape, size, and more. If you have any symbol, logo, or slogan, send it to us, and we will turn it into a fantastic patch.
              </p>
              <p class="text-base text-black">
                Furthermore, each patch is crafted with high-quality materials that can resist weather conditions, dirt, daily wear, and washing. The patch remains in good condition, and its colors will not fade for years to come. Choose from various backing options, including hook and loop, sew-on, iron-on, or adhesive, to ensure it stays in place. Besides, you can also order <a href="{{route('police-patches')}}" class="link-stiling" bis_skin_checked="1">police patches</a> and <a href="{{route('motorcycle-patches')}}" class="link-stiling" bis_skin_checked="1">motorcycle patches</a> from our designers.
              </p>

					</div>
					<div class="" bis_skin_checked="1">
						<img src="{{asset('images/morale-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Custom Morale Patches" title="Custom Morale Patches">
					</div>
				</div>
			</div>
	</div></section>
  <section class="overflow-hidden mb-4">
		<div class="container px-5 mx-auto py-8" bis_skin_checked="1">
			<div class="mx-4 lg:mx-12" bis_skin_checked="1">
				<div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-x-8" bis_skin_checked="1">
					<div class="order-last lg:order-first" bis_skin_checked="1">
						<img src="{{asset('images/morale-patches2.webp')}}" alt="Custom-Made Morale Patches" title="Custom-Made Morale Patches" class="mx-auto w-[600px] mt-8">
					</div>
					<div bis_skin_checked="1">
						<h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
							Bring Fire to Your Fashion with Our Custom-Made Morale Patches</h2>
						<p class="text-base text-black">
                      A custom morale patch can help you showcase your personality and values without needing to say a word. Whether you want to make a serious statement or just produce something humorous, your patch can speak a lot. Attach them to your coats, caps, gear, or bags to help your style pop. Our morale patches look great and always stay in their place. 
        						</p>
        						<p class="text-base text-black my-2">
                      We simplify the procedure for you. Share your concept, and we will assist you in creating a wonderful morale patch. Fine details, crisp lines, and vibrant colors are produced using 3D design techniques. Small text or symbols will also be prominently displayed on the finished patch. In addition to that, you can also customize <a href="{{route('name-patches')}}" class="link-stiling" bis_skin_checked="1">name patches</a> and <a href="{{route('jacket-patches')}}" class="link-stiling" bis_skin_checked="1">jacket patches</a> with us.
        						</p>
        						<p class="text-base text-black">
                      Aside from being aesthetically pleasing, morale patches typically signify a specific meaning. Some indicate a mission, a job well done, or a close relationship among teammates. Others just help people smile or show you what matters. We can quickly create either a single patch or a batch for you without compromising on quality. Simply send us your concept, and we'll create a bespoke patch that you'll be proud to wear.
						</p>

					</div>
				</div>
			</div>
	</div>
	</section>
	
 @include('include.counter')

 @include('include.featured-section')


<section class="py-12 bg-section">
  <div class="mx-auto px-4">
    <div class="flex flex-col items-center text-center text-white">
      <h2 class="text-3xl font-bold ">
       Design Your Custom Morale Patch with Any Design You Imagine
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-morale.webp')}}"
          alt="Design Your Custom Morale Patch"
          title="Design Your Custom Morale Patch"
          loading="lazy"
          class="w-full h-auto rounded"
          width="580"
          height="391"
        />
      </div>

      <div class="w-full flex flex-col justify-center space-y-6 text-white p-4 text-sm mt-6">
        <div>
          <span class="text-lg font-semibold block mb-5">1. High-Quality Materials for Durability </span>
          <p class="mt-2">
            We begin with premium materials designed to endure – to withstand everyday wear and washing. Our custom morale patches maintain their color, texture, and details over time.
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Skilled Craftsmanship for Exact Design Accuracy </span>
          <p class="mt-2">
            No challenge is too great for our experienced team, including the most detailed designs. We meticulously produce your design with precision, ensuring it looks exactly as you envisioned.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Strong Backing for Easy Attachment and Hold</span>
          <p class="mt-2">
            Our custom-made morale patches feature strong backing choices. Whether you choose Velcro, sew-on, or iron-on backing, each one will stay securely in place—no peeling, fraying, or slipping.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Custom Designs That Suit Every Style </span>
          <p class="mt-2">
            We guarantee your patch suits your style. You pick the shape, size, and colors; our team handles the rest. Simply share your concept with us, and we'll bring your design to life.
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
          <img src="{{asset('images/morale-testimonial1.webp')}}" loading="lazy" alt="Charlotte" title="Charlotte">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Charlotte </h4>
          <p class="">
            “I ordered some morale patches for my team, and they came out fantastic! With the 3D effect, the colors are brilliant and the details really stand out. Swapping patches on our equipment is quite simple thanks to the Velcro backing. The team also excelled at helping me refine the design. Highly recommend for those seeking quality and rapid service!”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/morale-testimonial2.webp')}}" loading="lazy" alt="Edward" title="Edward">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Edward</h4>
          <p class="">
            “These morale patches are precisely what I dreamed of. I received one to honor the anniversary of my unit, and everyone adored it. Even after rough use and exposure to rain, the patch on my jacket remains sturdy and does not fade or peel. The adhesive backing adhered beautifully to my bag, and the entire process ran easily.”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/morale-testimonial3.webp')}}" loading="lazy" alt="Lily" title="Lily">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Lily</h4>
          <p class="">
            “I sent a humorous design idea for a birthday gift, and the team helped me refine it. The patch is both adaptable and strong, and its colors and textures are vivid. It came promptly and was packed securely. I will surely return soon for more morale patches. Really impressed with their services!”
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
  <div class="container mx-auto px-6 lg:px-28 grid grid-cols-1 lg:grid-cols-2 items-center gap-10 lg:gap-20 relative z-10">
    
    <!-- Left content -->
    <div class="lg:pl-8 mt-5 lg:mt-0 items-center">
      <h2 class="text-3xl font-bold mb-4 text-white">Order Your Custom Morale Patch Today!</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
        Do you have questions or ideas related to your morale patches, or would you like to discuss them further? Contact our skilled design team anytime – we are ready to support you.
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
        src="{{ asset('images/morale-cta.webp') }}" 
        alt="Order Your Custom Morale Patch Today!" title="Order Your Custom Morale Patch Today!" 
        loading="lazy" 
        width="315px"
        height="315px"
        class="max-w-md object-contain object-right"
      />
    </div>

  </div>
</div>




@endsection