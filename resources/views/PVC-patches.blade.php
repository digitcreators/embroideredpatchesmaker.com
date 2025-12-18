@extends('include.main')
@section('title' , 'Premium Custom PVC Patches for Jackets & Uniforms')
@section('description' , 'Make your mark with our custom PVC patches featuring vibrant colors, sharp details, and built to last on any uniform, backpack, gear, jacket, and beyond.
')
@section('meta_keywords'  , 'Custom PVC Patches')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/pvc-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <!-- LEFT SIDE CONTENT -->
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Get Noticed with Our High-Style <span class="c-text">Custom PVC Patches</span> Made in USA
    </h1>
    <p class="ml-4 mt-3">
      Add personality to your gear with our custom PVC patches—built to last, styled to impress. They are ideal for bags, clothes, jackets, and more since they are water-resistant, lightweight, and flexible. We help you stand out with creative patches that not only last long but also leave a lasting impression.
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
      <a href="{{route('get-quote')}}" class="btn-order">Buy a Custom PVC Patch!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/pvc-header.webp') }}" 
         alt="Custom PVC Patches Made in USA" title="Custom PVC Patches Made in USA"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Our Durable and Dashing PVC Patches - Built for Style and Strength </h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded " title="Get free quote for bullion patches">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/pvc-img1.webp')}}"
          alt="PVC Patches"
          title="PVC Patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/pvc-img2.webp')}}"
          alt="PVC Patches"
          title="PVC Patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/pvc-img3.webp')}}"
          alt="PVC Patches"
          title="PVC Patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/pvc-img4.webp')}}"
          alt="PVC Patches"
          title="PVC Patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/pvc-img5.webp')}}"
          alt="PVC Patches"
          title="PVC Patches"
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
							Make It Yours with Our Trendy Personalized PVC Patches </h2>
              <p class="text-base text-black">
                Are you looking for patches that instantly grab attention? Look no further than Embroidered Patches Maker since our PVC patches are the best option. They are designed to withstand rough use and outdoor activities, making them ideal for military uniforms. Our PVC military patches are durable, fade-resistant, and easy to clean. These patches are waterproof and can handle harsh weather conditions. They can be used on jackets, bags, caps, apparel, etc. 
              </p>
              <p class="text-base text-black my-2">
                Moreover, there are several backing options available to secure these PVC patches in place, including sew-on, iron-on, and hook-and-loop. Custom PVC patches with Velcro can be easily reused and removed. These patches are flexible and lightweight, making them suitable for sportswear and tactical gear. Whether you want a minimalist design or something fun and colorful, we create custom 3D PVC patches that will grab eyeballs.
              </p>
              <p class="text-base text-black">
                Furthermore, we go beyond PVC patches and create beautiful PVC <a href="{{route('custom-hat-patches')}}" class="link-stiling" bis_skin_checked="1">hat patches</a> and <a href="{{route('soccer-patches')}}" class="link-stiling" bis_skin_checked="1">soccer patches</a> as well. We will send you a digital mockup for you to review the design. Once you approve of it, we will start working on it to finalize it. Our PVC patches are the way to go, featuring bold colors, catchy logos, unique shapes, and a soft texture.
              </p>

					</div>
					<div class="" bis_skin_checked="1">
						<img src="{{asset('images/pvc-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Personalized PVC Patches" title="Personalized PVC Patches">
					</div>
				</div>
			</div>
	</div></section>
  <section class="overflow-hidden mb-4">
		<div class="container px-5 mx-auto py-8" bis_skin_checked="1">
			<div class="mx-4 lg:mx-12" bis_skin_checked="1">
				<div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-x-8" bis_skin_checked="1">
					<div class="order-last lg:order-first" bis_skin_checked="1">
						<img src="{{asset('images/pvc-patches2.webp')}}" alt="PVC Patch Manufacturer" title="PVC Patch Manufacturer" class="mx-auto w-[600px] mt-8">
					</div>
					<div bis_skin_checked="1">
						<h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
							Wearable Art Starts with the Right PVC Patch Manufacturer </h2>
						<p class="text-base text-black">
              Fed up with fading, cracking, and fraying of patches? Our bespoke PVC patches will revolutionize things. We produce PVC patches with strong textures, brilliant colors, and unique designs that truly stand out. These patches serve a purpose and are not only embellishments. They can endure extreme weather conditions such as sun, rain, and dirt. Being washable and weather-resistant, PVC patches are ideal for jackets, backpacks, tactical gear, uniforms, and more.
						</p>
						<p class="text-base text-black my-2">
              What sets us apart is that we improve your design rather than just replicating it. Want glow-in-the-dark accents, custom shapes, or 3D layers? Done. You dream it; we bring it to life. We provide regular quality, quick turnaround, and a personalized experience. Simply peel, press, or attach with Velcro, and you are good to go. Our PVC patches look great and work really well. 
						</p>
						<p class="text-base text-black">
              Simply let us know what you want, and we will guide you through it. Running out of ideas? No issue. We will handle it. It doesn't matter whether it is a big order or a small one. Additionally, you can order name patches and logo patches from our platform. Our patches maintain their shape, color, and texture even after long-term use.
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
        Design Your Custom PVC Patch with Any Design You Imagine
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-pvc.webp')}}"
          alt="Design Your Custom PVC Patch"
          title="Design Your Custom PVC Patch"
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
            We begin with premium materials designed to endure – to withstand everyday wear and washing. Our 3D PVC patches maintain their color, texture, and details over time.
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
            Our PVC rubber patches feature strong backing choices. Whether you choose Velcro or adhesive backing, each one will stay securely in place—no peeling, fraying, or slipping.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Custom Designs That Suit Every Style</span>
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
          <img src="{{asset('images/pvc-testimonial1.webp')}}" loading="lazy" alt="Sophia" title="Sophia">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Sophia</h4>
          <p class="">
            "I found patches for my outdoor brand, and these PVC patches turned out to be just amazing. They maintained form and color despite mud, sunlight, and rain. They seem neat, strong, and really professional."
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/pvc-testimonial2.webp')}}" loading="lazy" alt="Matt" title="Matt">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Matt</h4>
          <p class="">
            “I had no idea where to get high-quality PVC patches from until I came across this platform. The 3D design gave our team logo a super cool look, and it fitted flawlessly on our coats. People keep asking where we got them!”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/pvc-testimonial3.webp')}}" loading="lazy" alt="Rachel" title="Rachel">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Rachel</h4>
          <p class="">
            “For our military uniforms, we ordered custom patches, and the quality blew me away. Applying and removing was effortless thanks to the Velcro backing. They are tough, fade-resistant, and look great.”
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
      <h2 class="text-3xl font-bold mb-4 text-white">Design Your PVC Patch Today!</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
        Connect with our support team and share your ideas with us. We will guide you in selecting material, size, shape, and backing options for your PVC patches.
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
        src="{{ asset('images/pvc-cta.webp') }}" 
        alt="Design Your PVC Patch Today!" title="Design Your PVC Patch Today!" 
        loading="lazy" 
        width="315px"
        height="315px"
        class="max-w-md object-contain object-right"
      />
    </div>

  </div>
</div>




@endsection