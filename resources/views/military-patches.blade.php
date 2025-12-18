@extends('include.main')
@section('title' , 'Custom Military Patches – Proudly Made for Heroes')
@section('description' , 'Design custom military patches that are built to be strong, meaningful, and reflect your purpose, perfect for gear, jackets, uniforms, bags, and more.  
')
@section('meta_keywords'  , 'Custom Military Patches')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/military-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <!-- LEFT SIDE CONTENT -->
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Honor Your Service and Mission with Our Premium <span class="c-text">Custom Military Patches</span>
    </h1>
    <p class="ml-4 mt-3">
      Show your pride with our best custom military patches, stitched with precision and made to last. You can choose your colors, symbols, and dates to design patches that honor what you have experienced and carry your story forward. These patches are your badge of honor, so be proud to wear or share.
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
      <a href="{{route('get-quote')}}" class="btn-order">Hire Military Patch Designers!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/military-header.webp') }}" 
         alt="Custom Military Patches" title="Custom Military Patches"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Our Tough, Timeless Military Patches Built for Brave Moments </h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded " title="Get free quote for bullion patches">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/military-img1.webp')}}"
          alt="Military patches"
          title="Military patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/military-img2.webp')}}"
          alt="Military patches"
          title="Military patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/military-img3.webp')}}"
          alt="Military patches"
          title="Military patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/military-img4.webp')}}"
          alt="Military patches"
          title="Military patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/military-img5.webp')}}"
          alt="Military patches"
          title="Military patches"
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
							Get Unique and Personalized Military Patches to Show Your Spirit</h2>
              <p class="text-base text-black">
                Military patches reflect your service, your values, and your identity. Here, we create patches that honor your journey. Our team collaborates with you to develop patches that are meaningful and truly reflect tradition. You will select your style, shape, colors, sizes, and message. If you have a badge idea in your mind, share it with us, and we will turn it into an authentic and meaningful military patch.
              </p>
              <p class="text-base text-black my-2">
                Additionally, we create patches from extremely strong, durable materials that can withstand the test of daily wear, field conditions, and washing. Our patches retain sharpness, color, and texture throughout. We offer different backing options, including sew-on, Velcro, and iron-on, ensuring your patch stays in place and looks great on uniforms, bags, jackets, and gear.
              </p>
              <p class="text-base text-black">
                Furthermore, we value our customers’ feedback and ensure that they are 100% satisfied with the results. Before production, we provide a digital mockup of the patch design for your review and to request any necessary modifications to the design. Once you approve of it, we will start working on it to finalize it. In addition to fully customized military patches, we also offer <a href="{{route('police-patches')}}" class="link-stiling" bis_skin_checked="1">police patches</a> and <a href="{{route('uniform-patches')}}" class="link-stiling" bis_skin_checked="1">uniform patches</a>, all designed with accuracy and care. 
              </p>

					</div>
					<div class="" bis_skin_checked="1">
						<img src="{{asset('images/military-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Personalized Military Patches" title="Personalized Military Patches">
					</div>
				</div>
			</div>
	</div></section>
  <section class="overflow-hidden mb-4">
		<div class="container px-5 mx-auto py-8" bis_skin_checked="1">
			<div class="mx-4 lg:mx-12" bis_skin_checked="1">
				<div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-x-8" bis_skin_checked="1">
					<div class="order-last lg:order-first" bis_skin_checked="1">
						<img src="{{asset('images/military-patches2.webp')}}" alt="Embroidered Military Patches" title="Embroidered Military Patches" class="mx-auto w-[600px] mt-8">
					</div>
					<div bis_skin_checked="1">
						<h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
							Bold and Rugged Embroidered Military Patches That Wear Your Story Proudly</h2>
						<p class="text-base text-black">
              At Embroidered Patches Maker, we simplify things for you. Simply tell us your vision, and our team will create a patch to match it. Want to include a symbol, date, unit name, or motto? No problem. Every patch is designed to meet your specifications. Moreover, you can select from various types of patches, including custom embroidered military patches, woven military patches, PVC military patches, printed military patches, and Velcro military patches.
						</p>
						<p class="text-base text-black my-2">
              Our military patches are crafted from high-quality materials and are designed to be durable and long-lasting. They don’t fade or fall apart. They can cope with washing, harsh weather, and daily wear. These are ideal for veterans, ceremonies, active duty, or simply as a keepsake. Whether you need one patch or many, we will create it to look excellent and last for years to come.
						</p>
						<p class="text-base text-black">
              From <a href="{{route('logo-patches')}}" class="link-stiling" bis_skin_checked="1">logo patches</a> to <a href="{{route('soccer-patches')}}" class="link-stiling" bis_skin_checked="1">soccer patches</a>, we produce patches with vibrant colors and fine stitching. There is no need for a big order. Our team works efficiently and always keeps you in the loop throughout the process. You should take pride in your military service. So, let's make a patch you can proudly wear.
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
        Design Your Military Patch with Any Design Of Your Choice
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-military.webp')}}"
          alt="Design Your Military Patch"
          title="Design Your Military Patch"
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
            We begin with premium materials designed to endure – to withstand everyday wear and tear. Our custom military patches maintain their color, texture, and details over time.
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
            Specially designed for uniforms and tactical gear, our patches feature strong backing choices. Whether you choose sew-on or hook-and-loop, each one ensures reliable attachment and will stay securely in place.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Custom Designs for All Branches and Units</span>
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
          <img src="{{asset('images/military-testimonial1.webp')}}" loading="lazy" alt="Brian" title="Brian">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Brian</h4>
          <p class="">
            "I had custom military patches made from them, and they looked amazing. Everyone was crazy about them, and it felt great to wear something that brought back memories of the time we spent together."
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/military-testimonial2.webp')}}" loading="lazy" alt="Rachel" title="Rachel">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Rachel</h4>
          <p class="">
            "I ordered patches for our old team. The team was friendly and supportive. The patches came out precisely how I envisioned, so it means so much to me."
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/military-testimonial3.webp')}}" loading="lazy" alt="Mike" title="Mike">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Mike</h4>
          <p class="">
            "The patches are nicely crafted and feel sturdy. We used them on our uniforms, and despite daily wear, they have lasted quite a while. Extremely happy with their service!"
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
      <h2 class="text-3xl font-bold mb-4 text-white">Design Your Custom Military Patch Today!</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
        Get in touch with our skilled design team with your queries, concerns, or special requests. We are always ready to listen to your feedback and excited to work with you!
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
        src="{{ asset('images/military-cta.webp') }}" 
        alt="Design Your Custom Military Patch Today!" title="Design Your Custom Military Patch Today!" 
        loading="lazy" 
        width="315px"
        height="315px"
        class="max-w-md object-contain object-right"
      />
    </div>

  </div>
</div>




@endsection