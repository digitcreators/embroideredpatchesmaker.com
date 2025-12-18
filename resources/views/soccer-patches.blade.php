@extends('include.main')
@section('title' , 'Custom Soccer Patches | Professional Team Branding')
@section('description' , 'Personalize your gear with our unique custom soccer patches for every match, milestone, and memory. Our patches are built for comfort and made to last. 
')
@section('meta_keywords'  , 'Custom Soccer Patches')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/soccer-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <!-- LEFT SIDE CONTENT -->
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Score Big with <span class="c-text">Custom Soccer Patches</span> That Celebrate Every Goal and Glory 
    </h1>
    <p class="ml-4 mt-3">
      Show the world what your team stands for with our high-quality custom soccer patches. Our experienced design team creates durable, lightweight, and flexible patches that retain their color and shape match after match. We help teams of all kinds to wear their passion with pride. 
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
      <a href="{{route('get-quote')}}" class="btn-order">Buy a Soccer Patch!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/soccer-header.webp') }}" 
         alt="Custom Soccer Patches" title="Custom Soccer Patches"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Check Out Our Soccer Jersey Patches with Bold Colors and Strong Backing </h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded ">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/soccer-img1.webp')}}"
          alt="Soccer patches"
          title="Soccer patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/soccer-img2.webp')}}"
          alt="Soccer patches"
          title="Soccer patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/soccer-img3.webp')}}"
          alt="Soccer patches"
          title="Soccer patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/soccer-img4.webp')}}"
          alt="Soccer patches"
          title="Soccer patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/soccer-img5.webp')}}"
          alt="Soccer patches"
          title="Soccer patches"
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
              USA Soccer Patches Company That Goes the Extra Mile for Your Team</h2>
              <p class="text-base text-black">
                Your patch shows pride in your soccer team and a sense of unity. Using durable designs, great textures, and next-level detail, we produce bespoke soccer patches that reflect the spirit of your team. We enable you to transform a basic patch into something players and supporters are pleased to wear—whether you need sew-on soccer patches, iron-on soccer patches, or soccer patches for backpacks.
              </p>
              <p class="text-base text-black my-2">
                Moreover, our patches are designed for motion rather than simply sewn. We use breathable, lightweight materials that are perfect for all weather conditions and soccer matches. Looking for sponsorship logos? We perfectly incorporate brand patches that would go well with your design or colors. Every piece is customizable according to your preferences, so choose your colors, shape, size, etc.
              </p>
              <p class="text-base text-black">
                Furthermore, we understand time is essential. This is why we offer a quick turnaround without compromising quality. And if your team has a vision but no design yet, no problem. Our skilled design team is here to guide you with every aspect. You can also order <a href="{{route('motorcycle-patches')}}" class="link-stiling" bis_skin_checked="1">motorcycle patches</a> and <a href="{{route('pvc-patches')}}" class="link-stiling" bis_skin_checked="1">PVC patches</a> from us. So, let's design a patch that players will love to wear and that spectators in the stands will cheer for.
              </p>

					</div>
					<div class="" bis_skin_checked="1">
						<img src="{{asset('images/soccer-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="USA Soccer Patches" title="USA Soccer Patches">
					</div>
				</div>
			</div>
	</div></section>
  <section class="overflow-hidden mb-4">
		<div class="container px-5 mx-auto py-8" bis_skin_checked="1">
			<div class="mx-4 lg:mx-12" bis_skin_checked="1">
				<div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-x-8" bis_skin_checked="1">
					<div class="order-last lg:order-first" bis_skin_checked="1">
						<img src="{{asset('images/soccer-patches2.webp')}}" alt="Custom Soccer Patches" title="Custom Soccer Patches" class="mx-auto w-[600px] mt-8">
					</div>
					<div bis_skin_checked="1">
						<h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
							Elevate Team Spirit with Our High-Quality Custom Soccer Patches</h2>
						<p class="text-base text-black">
              At Embroidered Patches Maker, we create limited-edition patches for holidays, events, and tournaments that players and fans will cherish. We offer a variety of flexible sizing and placement choices, from shoulder patches, chest logos, to custom embroidered soccer patches. Every piece is designed to match your uniform without limiting movement or getting irritating during the match.
						</p>
						<p class="text-base text-black my-2">
              Are you seeking eco-friendly alternatives? We offer those as well. Our eco-friendly patch materials help your team to show that they care about the environment too. Choose recycled threads, low-impact dyes, or products with minimal waste production for a more environmentally friendly match. Besides soccer patches, we also craft <a href="{{route('morale-patches')}}" class="link-stiling" bis_skin_checked="1">morale patches</a> and <a href="{{route('business-patches')}}" class="link-stiling" bis_skin_checked="1">business patches</a> with long-lasting quality. You can iron them, sew them, or use Velcro backings to swap easily.
						</p>
						<p class="text-base text-black">
              Want a boost in team morale? We also develop inspirational patches—words, symbols, or mascots meant for coaching jackets, training kits, or gear bags. And, of course, we ship all over the world. We enable quick, dependable, and ready-for-kickoff patch distribution. Whether you want to order a single patch or bulk custom soccer patches, we treat each order with the same care and attention to detail that your team deserves.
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
       Design Your Soccer Patch Exactly the Way You Imagine
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-soccer.webp')}}"
          alt="Design Your Soccer Patch"
          title="Design Your Soccer Patch"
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
            We begin with premium materials designed to endure – to withstand everyday wear and washing. Our soccer jersey patches maintain their colors, texture, and shape over time.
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
            Our soccer patches for jerseys feature strong backing choices. Whether you choose sew-on or iron-on, each one will stay securely in place—no peeling, fraying, or slipping.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Custom Designs for Every Team and Level</span>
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
          <img src="{{asset('images/soccer-testimonial1.webp')}}" loading="lazy" alt="Tomlinson" title="Tomlinson">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Tomlinson</h4>
          <p class="">
            “For our team’s 4th anniversary, we ordered custom soccer patches and were amazed by the quality. The colors were vivid, the stitching was flawless, and they withstood rain, sweat, and the sun. We will certainly order again!”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/soccer-testimonial2.webp')}}" loading="lazy" alt="Jessie" title="Jessie">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Jessie</h4>
          <p class="">
            “I sent a rough concept of our team emblem, and they transformed it into a fantastic patch. Even the smallest details blended in perfectly. Everyone on the squad immediately saw it, and it gave us a genuine feeling of oneness. Moreover, it was delivered more quickly than expected.”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/soccer-testimonial3.webp')}}" loading="lazy" alt="Daniel" title="Daniel">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Daniel</h4>
          <p class="">
            “These patches gave our jersey a top-quality appearance. Sponsor logos were also added on the sleeves, and they looked great. The support team also assisted us in adjusting the size to better match our uniforms. Excellent customer experience throughout!”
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
    <div class="lg:pl-8 mt-5 lg:mt-0">
      <h2 class="text-3xl font-bold mb-4 text-white">Customize Your Soccer Patch Today!</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
        Get in touch with our design team with your questions, ideas, or feedback. We will help you shape your vision into a stunning patch – we are just a message away.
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
        src="{{ asset('images/soccer-cta.webp') }}" 
        alt="Customize Your Soccer Patch Today!" title="Customize Your Soccer Patch Today!"
        loading="lazy" 
        width="315px"
        height="315px"
        class="max-w-md object-contain object-right"
      />
    </div>

  </div>
</div>




@endsection