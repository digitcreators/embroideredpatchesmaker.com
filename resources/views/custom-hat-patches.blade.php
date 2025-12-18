@extends('include.main')
@section('title' , 'Custom Hat Patches for Every Style and Unique Look')
@section('description' , 'Get our premium custom hat patches in USA made with top-quality embroidery. Perfect for brands and events. Durable, stylish, and delivered fast nationwide.
')
@section('meta_keywords'  , 'Custom Hat Patches')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/hat-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <!-- LEFT SIDE CONTENT -->
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Striking <span class="c-text">Custom Hat Patches</span> in USA That Top Off Your Style
    </h1>
    <p class="ml-4 mt-3">
      Our custom hat patches are statements of identity, and not simply embellishments. They are built to represent you. Each patch is created with top-quality threads and expert craftsmanship to ensure it is durable and stylish. They retain their color, shape, and texture even after years of use.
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
      <a href="{{route('get-quote')}}" class="btn-order">Hire Hat Patch Makers In USA!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/hat-header.webp') }}" 
         alt="Custom Hat Patches in USA" title="Custom Hat Patches in USA"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Our Vibrant Custom Hat Patches That Capture Attention Instantly </h3>
     <a href="{{route('get-quote')}}" class="hidden md:block bg-btn px-6 py-2 rounded " title="Get free quote for bullion patches">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/hat-img1.webp')}}"
          alt="custom hat patches"
          title="custom hat patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/hat-img2.webp')}}"
          alt="hat patches"
          title="hat patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/hat-img3.webp')}}"
          alt="hat patches"
          title="hat patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/hat-img4.webp')}}"
          alt="hat patches"
          title="hat patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/hat-img5.webp')}}"
          alt="hat patches"
          title="hat patches"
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
							Make Every Outfit Pop with Our Embroidered Hat Patches USA</h2>
              <p class="text-base text-black">
                Do you want to add a unique touch to your hats? No problem! We will help you showcase your unique style and brand with a personal touch. We create stunning embroidered hat patches that can be added to any type of hat, whether it is a beanie or a baseball cap. Additionally, our embroidered patches for hats are designed for durability and to withstand rough use and daily washing. 
              </p>
              <p class="text-base text-black my-2">
                They are long-lasting and stitched with precision and care. You can choose from different backing options such as Velcro, sew-on, or iron-on. Running out of ideas for designing your hat patch? We have you covered. Just talk to our designers and share your rough concept with them. They will turn it into a unique and beautiful patch that you will surely love.
              </p>
              <p class="text-base text-black">
                Furthermore, our team provides digital mockups before production begins so that you can get an idea of what the patch is going to look like. You can then ask for amendments til you are happy with the design and get your patch prepared according to your style and needs. We make different types of hat patches, including PVC hat patches, flag hat patches, and embroidered cap patches etc.
              </p>

					</div>
					<div class="" bis_skin_checked="1">
						<img src="{{asset('images/hat-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Embroidered Hat Patches USA" title="Embroidered Hat Patches USA">
					</div>
				</div>
			</div>
	</div></section>
  <section class="overflow-hidden mb-4">
		<div class="container px-5 mx-auto py-8" bis_skin_checked="1">
			<div class="mx-4 lg:mx-12" bis_skin_checked="1">
				<div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-x-8" bis_skin_checked="1">
					<div class="order-last lg:order-first" bis_skin_checked="1">
						<img src="{{asset('images/hat-patch-2.webp')}}" alt="Custom Cap Patch in USA" title="Custom Cap Patch in USA" class="mx-auto w-[600px] mt-8">
					</div>
					<div bis_skin_checked="1">
						<h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
							Add Flair to Your Hats with Our Colorful Custom Cap Patch in USA</h2>
						<p class="text-base text-black">
              Create one-of-a-kind hats using personalized hat patches made only for you. Our custom embroidered patches for hats are an excellent way to showcase your flair and make a strong statement. We create a diverse range of patch designs, including <a href="{{route('logo-patches')}}" class="link-stiling" bis_skin_checked="1">logo patches</a>, <a href="{{route('jacket-patches')}}" class="link-stiling" bis_skin_checked="1">jacket patches</a>, and various other types of patches. You may customize everything: your logo, size, colors, shape, and text. 
						</p>
						<p class="text-base text-black my-2">
              Moreover, if you want to promote your brand or simply express your identity, our custom embroidered hat patches are sure to turn heads. You can use them as giveaways, uniforms, or everyday style. The best part is that our patches are durable and do not fade, fray, or peel. That’s why customers continue to come back to us for more.
						</p>
						<p class="text-base text-black">
              Every patch is crafted from high-quality materials and designed to withstand daily wear and tear. If you are starting from scratch, we also offer design assistance. Simply send your concept or drawing; our creative team will create a professional, patch-ready design. With rapid turnaround times and excellent customer service, we welcome both small and large orders. So, start creating your unique patch now and add personality to your favorite cap!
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
        Design Your Hat Patches in USA and Show Off Your Identity 
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-hat.webp')}}"
          alt="Design Your Hat Patches"
          title="Design Your Hat Patches"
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
            We begin with premium materials made to endure—ideal for daily use. Our custom hat patches maintain their color, texture, and brightness over time.
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Skilled Craftsmanship for Exact Design Accuracy </span>
          <p class="mt-2">
            No challenge is too great for our experienced team, including the most intricate hat designs. We meticulously produce your design with precision, ensuring it looks exactly as you envisioned.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Strong Backing for Easy Attachment and Hold</span>
          <p class="mt-2">
            Explicitly designed for hats, our patches feature strong backing choices. Whether you choose sew-on or iron-on, each one will keep your hat fashionable and comfortable while staying securely in place.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Custom Designs That Suit Every Hat Style</span>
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
          <img src="{{asset('images/hat-testimonial1.webp')}}" loading="lazy" alt="Caroline" title="Caroline">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Caroline</h4>
          <p class="">
            “Unbelievable quality! The colors are brilliant, the stitching is crisp, and they fit perfectly on our hats. Will certainly be ordering again!
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/hat-testimonial2.webp')}}" loading="lazy" alt="Robert" title="Robert">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Robert</h4>
          <p class="">
            "I was amazed by how our school team caps looked. The team assisted with the design and ensured every aspect was accurate and clean. The youngsters adored them!”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/hat-testimonial3.webp')}}" loading="lazy" alt="Stacey" title="Stacey">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Stacey</h4>
          <p class="">
            "These patches are fantastic! I submitted a rough design, and they produced a superb patch that looks fantastic on my cap. It was simple to apply and has not moved from its place.”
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
      <h2 class="text-3xl font-bold mb-4 text-white">Start Creating Your Hat Patch Now!</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
        Tell our professional designers your ideas and approach. We will design distinctive, visually striking hat patches that will look excellent right now and remain fashionable for years to come.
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
        src="{{ asset('images/hat-cta.webp') }}" 
        alt="Start Creating Your Hat Patch Now!" title="Start Creating Your Hat Patch Now!" 
        loading="lazy" 
        width="315px"
        height="315px"
        class="max-w-md object-contain object-right"
      />
    </div>

  </div>
</div>




@endsection