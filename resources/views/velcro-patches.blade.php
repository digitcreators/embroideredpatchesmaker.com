@extends('include.main')
@section('title' , 'High-Quality Custom Velcro Patches That Improve Your Style')
@section('description' , 'Personalize your gear in seconds with custom Velcro patches made for quick swaps, a tough grip, and endless flexibility for work, play, or everyday wear.
')
@section('meta_keywords'  , ' Custom Velcro Patches')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/velcro-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <!-- LEFT SIDE CONTENT -->
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Switch It Up with Our Versatile <span class="c-text">Custom Velcro Patches</span> 
    </h1>
    <p class="ml-4 mt-3">
      Changing your appearance whenever you want is quite easy with versatile custom velcro patches. They adhere strongly and can be removed without damaging your bags, jackets, or uniforms. You just need to press to attach and peel to remove it. It's a quick and enjoyable way to express your mood, message, or style.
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
      <a href="{{route('get-quote')}}" class="btn-order">Buy a Custom Velcro Patch!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/velcro-header.webp') }}" 
         alt="Versatile Custom Velcro Patches" title="Versatile Custom Velcro Patches"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Explore Our Smart and Secure Velcro Patches in USA That You Can Swap Anytime </h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded ">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/velcro-img1.webp')}}"
          alt="Velcro patches"
          title="Velcro patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/velcro-img2.webp')}}"
          alt="Velcro patches"
          title="Velcro patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/velcro-img3.webp')}}"
          alt="Velcro patches"
          title="Velcro patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/velcro-img4.webp')}}"
          alt="Velcro patches"
          title="Velcro patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/velcro-img5.webp')}}"
          alt="Velcro patches"
          title="Velcro patches"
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
              Keep It Fresh with Our Top-Quality Personalized Velcro Patches</h2>
              <p class="text-base text-black">
                Velcro patches are easy to use. They can be easily applied and removed, and are suitable for use on various accessories and apparel. Whether you need Velcro patches for backpacks, custom Velcro patches for hats, or custom Velcro name patches, we design them all for you. Our patches are made of the highest quality materials, and they retain their colors and sharpness even after regular use, washing, and swapping. 
              </p>
              <p class="text-base text-black my-2">
                The best part is that these patches are flexible, and you can easily swap them from one place to another without damaging your fabric. Additionally, our talented designers offer incredible customization options for custom Velcro embroidered patches, including glow-in-the-dark thread and 3D embroidery, to make your patch truly eye-catching. 
              </p>
              <p class="text-base text-black">
                Furthermore, we are not limited to Velcro patches only, but craft amazing <a href="{{route('pvc-patches')}}" class="link-stiling" bis_skin_checked="1">PVC patches</a> and <a href="{{route('iron-patches')}}" class="link-stiling" bis_skin_checked="1">iron-on patches</a> too. Simply share your vision with us, and we will help you in selecting striking colors, cool designs, backing strength, and placement suggestions. We offer quick delivery services without compromising on quality and ensure expert quality control by checking each patch before delivering it to you. You can trust our patches to look great and be securely attached.
              </p>

					</div>
					<div class="" bis_skin_checked="1">
						<img src="{{asset('images/velcro-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Personalized Velcro Patches" title="Personalized Velcro Patches">
					</div>
				</div>
			</div>
	</div></section>
  <section class="overflow-hidden mb-4">
		<div class="container px-5 mx-auto py-8" bis_skin_checked="1">
			<div class="mx-4 lg:mx-12" bis_skin_checked="1">
				<div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-x-8" bis_skin_checked="1">
					<div class="order-last lg:order-first" bis_skin_checked="1">
						<img src="{{asset('images/velcro-patches2.webp')}}" alt="Custom Velcro Patches" title="Custom Velcro Patches" class="mx-auto w-[600px] mt-8">
					</div>
					<div bis_skin_checked="1">
						<h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
							Custom Velcro Patches Online for Uniforms, Gear, and More</h2>
						<p class="text-base text-black">
              Velcro patches are an excellent option for anyone wishing to rapidly and easily personalize their clothes, uniforms, and bags. Velcro-backed patches allow you to change out designs whenever you want, unlike classic sew-on ones. This gives you the freedom to effortlessly transform your appearance with military velcro patches, custom velcro patches for tactical vests, velcro name patches, and more.
						</p>
						<p class="text-base text-black my-2">
              Moreover, our velcro PVC patches are produced using cutting-edge, long-lasting hook-and-loop materials that can be firmly gripped but are also gently removed. This implies that you can safely apply your patch to anything, knowing it will remain in place throughout even rough use, but will easily come off when required. Beyond their usefulness, Velcro patches are a wise choice for groups and teams that need several patches for various tasks or objectives. 
						</p>
						<p class="text-base text-black">
              Through crisp, vivid detail, our design specialists help you bring your idea to life with limitless customization possibilities. Our team begins by listening to your design ideas and providing suggestions to refine your concept, ultimately creating a detailed digital mockup. We share the initial design with you, and after your approval, we move forward with production. Your satisfaction is our utmost priority.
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
       Design Your Velcro Patch with Any Design Of Your Choice
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-velcro.webp')}}"
          alt="Design Your Velcro Patch"
          title="Design Your Velcro Patch"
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
            We begin with premium materials made to endure—ideal for daily use. Our custom velcro patches maintain their color, texture, and brightness over time.
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Skilled Craftsmanship for Exact Design Accuracy </span>
          <p class="mt-2">
            No challenge is too great for our experienced team, including the most intricate designs. We meticulously produce your design with precision, ensuring it looks exactly as you envisioned.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Strong Backing for Easy Attachment and Hold</span>
          <p class="mt-2">
            Our custom velcro badge features strong backing choices for secure attachment. You can attach or remove it in seconds, and it stays securely in place.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Custom Designs That Suit Every Style and Purpose</span>
          <p class="mt-2">
            We guarantee your patch suits your style. You pick the design, size, and colors; our team handles the rest. Simply share your concept with us, and we'll bring your design to life.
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
          <img src="{{asset('images/velcro-testimonial1.webp')}}" loading="lazy" alt="Lara" title="Lara">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Lara</h4>
          <p class="">
            “I wanted patches that could be easily attached and removed from my clothes. And I got excellent quality patches from them. The team was really supportive and understood exactly what I needed—highly recommended!”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/velcro-testimonial2.webp')}}" loading="lazy" alt="Hudson" title="Hudson">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Hudson</h4>
          <p class="">
            "Working with this platform for a great experience! They turned my rough ideas into perfect Velcro patches. Although simple to apply when necessary, the patches are tough. Good customer support and speedy delivery!”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/velcro-testimonial3.webp')}}" loading="lazy" alt="Emma" title="Emma">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Emma</h4>
          <p class="">
            “My custom velcro patches stick wonderfully without any trouble, look stunning, and are durable. The customer support was warm and focused, and the entire process proceeded smoothly. Will certainly order again!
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
      <h2 class="text-3xl font-bold mb-4 text-white">Get Your Perfect Velcro Patch Today!</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
        Share your ideas with our design team. We will turn your concept into a fantastic Velcro patch that is easy to attach and remove from your clothing and gear.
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
        src="{{ asset('images/velcro-cta.webp') }}" 
        alt="Get Your Perfect Velcro Patch Today!" title="Get Your Perfect Velcro Patch Today!"
        loading="lazy" 
        width="315px"
        height="315px"
        class="max-w-md object-contain object-right"
      />
    </div>

  </div>
</div>




@endsection