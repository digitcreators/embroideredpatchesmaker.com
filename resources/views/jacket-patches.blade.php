@extends('include.main')
@section('title' , 'Custom Jacket Patches for Denim, Leather & Varsity Jackets')
@section('description' , 'Upgrade your jacket with our unique custom jacket patches to showcase your style. We make durable, colorful patches to match your vibe with every stitch.
')
@section('meta_keywords'  , ' Custom Jacket Patches')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/jacket-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <!-- LEFT SIDE CONTENT -->
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-3xl font-semibold mb-4 ml-4">
      Level Up Your Jacket Game with the Best <span class="c-text">Custom Jacket Patches</span> in USA
    </h1>
    <p class="ml-4 mt-3">
      With our trendy custom jacket patches, you can add your personal touch with a favorite quote, a symbol, or a design that feels uniquely you. Our patches are made using bright colors and fine thread. They are easy to apply and always remain in their place.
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
      <a href="{{route('get-quote')}}" class="btn-order">Buy Jacket Patches USA!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/jacket-header.webp') }}" 
         alt="Best Custom Jacket Patches in USA" title="Best Custom Jacket Patches in USA"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Our Stylish Custom Jacket Patches That Tell Your Story </h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded ">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/jacket-img1.webp')}}"
          alt="Jacket patches"
          title="Jacket patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/jacket-img2.webp')}}"
          alt="Jacket patches"
          title="Jacket patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/jacket-img3.webp')}}"
          alt="Jacket patches"
          title="Jacket patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/jacket-img4.webp')}}"
          alt="Jacket patches"
          title="Jacket patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/jacket-img5.webp')}}"
          alt="Jacket patches"
          title="Jacket patches"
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
              Wear Your Personality with Our Custom Patches for Jackets in  USA</h2>
             Do you want to add a personal and stylish touch to your jackets? Our custom embroidered jacket patches are the best way you can do it. You can make your jacket cool and creative with <a href="{{route('logo-patches')}}" class="link-stiling" bis_skin_checked="1">logo patches</a>, <a href="{{route('name-patches')}}" class="link-stiling" bis_skin_checked="1">name patches</a>, or <a href="{{route('velcro-patches')}}" class="link-stiling" bis_skin_checked="1">velcro patches</a> for jackets. We create patches in different sizes, shapes, and colors. You can select everything according to your preferences, and we will take care of it.
              </p>
              <p class="text-base text-black my-2">
                Moreover, our embroidered patches for jackets are made from top-quality materials that last for years. We have several good backing options to keep them intact, whether you want sew-on patches, iron-on patches for jackets, or stick them with Velcro. They do not come out even after regular use and washing.
              </p>
              <p class="text-base text-black">
                Our custom patches for jackets are ideal for promoting your brand, expressing your personal style, or simply adding a touch of fun to your clothes. Additionally, ordering on our platform is quite easy. Simply send us your design or share any ideas with us, and we will create a patch that makes your jacket a true style statement.
              </p>

					</div>
					<div class="" bis_skin_checked="1">
						<img src="{{asset('images/jacket-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Custom Patches for Jackets in  USA" title="Custom Patches for Jackets in  USA">
					</div>
				</div>
			</div>
	</div></section>
  <section class="overflow-hidden mb-4">
		<div class="container px-5 mx-auto py-8" bis_skin_checked="1">
			<div class="mx-4 lg:mx-12" bis_skin_checked="1">
				<div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-x-8" bis_skin_checked="1">
					<div class="order-last lg:order-first" bis_skin_checked="1">
						<img src="{{asset('images/jacket-patches2.webp')}}" alt="Embroidered Patches for Leather Jackets" title="Embroidered Patches for Leather Jackets" class="mx-auto w-[600px] mt-8">
					</div>
					<div bis_skin_checked="1">
						<h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
							Design Your Vibe with Our Embroidered Patches for Leather Jackets</h2>
						<p class="text-base text-black">
              Looking to make your jacket stand out, look cool, or be fun? A wonderful way to add your style is with our custom jacket patches. Whether your idea calls for your name or a fun symbol, we can make a beautiful patch out of it. Simply share your thoughts with us, and we will help make them a reality. We make patches that match any vibe and speak your message.
						</p>
						<p class="text-base text-black my-2">
              Moreover, the patch remains vibrant and lovely even after numerous wears and washes, thanks to our use of strong, high-quality fabric and threads. Our patches suit every kind of jacket style, whether it is letterman jacket patches, varsity jacket patches, or leather jacket patches. 
						</p>
						<p class="text-base text-black">
              Looking to transform an old jacket into something fresh and stylish? Add some playful embroidered patches for leather jackets to give it a unique touch! Whether you want to match with friends, teammates, or colleagues, we can produce patches in large quantities without compromising on quality. Each patch is crafted with precision, using durable materials and vibrant embroidery that complements your jacket perfectly. Our team is here to assist you at every step, ensuring you get exactly what you envision. So don’t wait—add some flair to your leather jacket with a custom embroidered patch made just for you! You can also explore our collection of <a href="{{route('soccer-patches')}}" class="link-stiling" bis_skin_checked="1">soccer patches</a> and <a href="{{route('motorcycle-patches')}}" class="link-stiling" bis_skin_checked="1">motorcycle patches</a> on our platform.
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
        Design Your Jacket Patch with Any Design Of Your Choice
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-jacket.webp')}}"
          alt="Design Your Jacket Patch"
          title="Design Your Jacket Patch"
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
            We begin with premium materials designed to endure – to withstand everyday wear. Our custom jacket patches maintain their color, texture, and details over time.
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
            Explicitly designed for jackets, our patches feature strong backing choices. Whether you choose sew-on or iron-on, each one will keep your jacket fashionable and comfortable while staying securely in place.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Custom Designs That Suit Every Jacket Style</span>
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
          <img src="{{asset('images/leather-testimonial1.webp')}}" loading="lazy" alt="David" title="David">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">David</h4>
          <p class="">
            "I gave them a rough concept, and they created an awesome patch for my leather jacket! The colors are vibrant, and the patch didn't peel off even after some washes. Truly impressed with their services!”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/leather-testimonial2.webp')}}" loading="lazy" alt="Alicia" title="Alicia">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Alicia </h4>
          <p class="">
            "I ordered custom patches for the jackets of my new brand, and they turned out better than I had hoped. Good fabric, neat stitching, and simple application. Will be ordering again shortly!”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/leather-testimonial3.webp')}}" loading="lazy" alt="Richard" title="Richard">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Richard </h4>
          <p class="">
            "The team was really supportive! They helped me create something wonderful, even though I had only an idea and no design in mind. The patch completely transformed the appearance of my old jacket. Excellent service and quick delivery as well."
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
      <h2 class="text-3xl font-bold mb-4 text-white">Design Your Jacket Patch Today!</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
        Our team will handle all your queries, address any doubts you may have, and listen to your feedback regarding your jacket patches. Please don’t hesitate to reach out to us.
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
        src="{{ asset('images/jacket-cta.webp') }}" 
        alt="Design Your Jacket Patch Today!" title="Design Your Jacket Patch Today!" 
        loading="lazy" 
        width="315px"
        height="315px"
        class="max-w-md object-contain object-right"
      />
    </div>

  </div>
</div>




@endsection