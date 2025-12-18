@extends('include.main')
@section('title' , 'Custom Logo Patches | High-Quality Embroidered Patches ')
@section('description' , ' Wear your brand proudly with our durable custom logo patches and make your identity unforgettable. Perfect for bags, hats, jackets, uniforms, and shirts.
')
@section('meta_keywords'  , 'Custom Logo Patches')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/logo-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <!-- LEFT SIDE CONTENT -->
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-3xl font-semibold mb-4 ml-4">
      Trendy <span class="c-text">Custom Logo Patches</span> in USA That Make Your Brand Pop
    </h1>
    <p class="ml-4 mt-3">
      Your logo tells your story and represents your brand. With our custom logo patches, you can establish an emotional connection with your target audience, making them more likely to remember and want to wear them. So, make your logo shareable and wearable with our cool and creative patches!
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
      <a href="{{route('get-quote')}}" class="btn-order">Hire a Custom Logo Patch Maker!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/logo-header.webp') }}" 
         alt="Custom Logo Patches in USA" title="Custom Logo Patches in USA"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Our One-of-a-Kind Logo Patches That Add Edge to Every Outfit</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded ">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/logo-img1.webp')}}"
          alt="Logo patches"
          title="Logo patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/logo-img2.webp')}}"
          alt="Logo patches"
          title="Logo patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/logo-img3.webp')}}"
          alt="Logo patches"
          title="Logo patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/logo-img4.webp')}}"
          alt="Logo patches"
          title="Logo patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/logo-img5.webp')}}"
          alt="Logo patches"
          title="Logo patches"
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
              Get Stylish Custom Logo Patches to Match Your Vibe</h2>
              <p class="text-base text-black">
                Logo patches are excellent tools for promoting your brand. We take pride in our service in creating bespoke logo patches that flawlessly reflect the personality of your business or organization. What distinguishes our logo patches? First, we emphasize accuracy and clarity. Your logo is the core of your brand, so we make sure every stitch emphasizes the specifics of your design. With clear lines, brilliant colors, and seamless textures that really stand out, we bring your logo patch design to life.
              </p>
              <p class="text-base text-black my-2">
                Moreover, we know that different patches are used for various purposes. We provide high-quality patches that adhere quickly and remain in place without damaging the fabric. Those seeking flexibility can find Velcro-backed patches, which let you easily exchange designs. Apart from logo patches, we also create <a href="{{route('name-patches')}}" class="link-stiling" bis_skin_checked="1">name patches</a> and <a href="{{route('business-patches')}}" class="link-stiling" bis_skin_checked="1">business patches</a>.
              </p>
              <p class="text-base text-black">
                Furthermore, we believe patches should be personal. That is why we provide complete customization: pick your patch size, shape, colors, even glow-in-the-dark thread or metallic accents. Every patch is designed to align with your brand’s objectives. Our logo patches enable you to stand out in a competitive market. So, order your personalized logo patches now and wear your brand proudly.
              </p>

					</div>
					<div class="" bis_skin_checked="1">
						<img src="{{asset('images/logo-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Custom Logo Patches" title="Custom Logo Patches">
					</div>
				</div>
			</div>
	</div></section>
  <section class="overflow-hidden mb-4">
		<div class="container px-5 mx-auto py-8" bis_skin_checked="1">
			<div class="mx-4 lg:mx-12" bis_skin_checked="1">
				<div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-x-8" bis_skin_checked="1">
					<div class="order-last lg:order-first" bis_skin_checked="1">
						<img src="{{asset('images/logo-patches2.webp')}}" alt="Custom Logo Patches" title="Custom Logo Patches" class="mx-auto w-[600px] mt-8">
					</div>
					<div bis_skin_checked="1">
						<h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
							Creative Custom Logo Patches in USA That Capture Your Personality </h2>
						<p class="text-base text-black">
              An excellent logo carries a narrative. A custom logo patch helps to convey it. We design custom embroidered logo patches that will help you get your message across. We help companies transform their logos into valuable accessories. Want to add a touch of streetwear flair to your business? Do you need a professional patch for corporate use? We will assist you in creating it exactly as you need.
						</p>
						<p class="text-base text-black my-2">
              Moreover, we provide woven, PVC, and leather logo patches—each contributing a distinct impression and character. You choose the material, color, shape, and size, and our team will handle the rest. From concept to the last stitch, our design team collaborates with you. And the outcome is simply tidy and clear logo patches, prepared to wow. Whether you want 
              <a href="{{route('custom-hat-patches')}}" class="link-stiling" bis_skin_checked="1">hat patches</a> or <a href="{{route('jacket-patches')}}" class="link-stiling" bis_skin_checked="1">jacket patches</a>, we provide quality, consistency, and a quick turnaround.
						</p>
						<p class="text-base text-black">
              In addition, our logo patches are available in various styles to suit your needs, including logo patches for clothing, custom logo patches for shirts, custom logo patches for hats, and embroidered logo patches. We also make iron-on custom logo patches, which can be easily applied to your apparel with a household iron.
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
        Design Your Logo Patch with Any Design Of Your Choice
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-logo.webp')}}"
          alt="Design Your Logo Patch"
          title="Design Your Logo Patch"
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
            We begin with premium materials designed to endure – to withstand everyday wear and tear. Our custom logo patches maintain their color, texture, and details over time.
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
            Our custom logo patches feature strong backing choices. Whether you choose sew-on or iron-on, each one will keep your clothes and accessories fashionable and comfortable while staying securely in place.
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
          <img src="{{asset('images/logo-testimonial1.webp')}}" loading="lazy" alt="Robert" title="Robert">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Robert</h4>
          <p class="">
            “For our restaurant uniforms, we ordered custom logo patches, and the results were fantastic! The colors perfectly align with our brand, the texture feels luxurious, and the team further added a professional touch to the design. Customers wonder where we got them!”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/logo-testimonial2.webp')}}" loading="lazy" alt="Marie" title="Marie">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Marie</h4>
          <p class="">
            "I run a small brand and was looking for a distinctive approach to brand our hoodies and sweatshirts. These logo patches simply exceeded our expectations, and the whole process was seamless. They precisely incorporated the subtle details in our complex logo!”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/logo-testimonial3.webp')}}" loading="lazy" alt="liam" title="liam">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">liam</h4>
          <p class="">
            "I was unsure about ordering logo patches online, but they got everything right and won my trust. It was great for outdoor activities and didn't even fade after multiple washes. We definitely will order again.“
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
      <h2 class="text-3xl font-bold mb-4 text-white">Create Your Unique Logo Patch Today!</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
        Connect with our design team if you have any questions, require clarification, or would like to share your ideas. We welcome feedback and look forward to working with you!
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
        src="{{ asset('images/logo-cta.webp') }}" 
        alt="Create Your Unique Logo Patch Today!" title="Create Your Unique Logo Patch Today!" 
        loading="lazy" 
        width="315px"
        height="315px"
        class="max-w-md object-contain object-right"
      />
    </div>

  </div>
</div>




@endsection