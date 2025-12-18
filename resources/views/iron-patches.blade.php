@extends('include.main')
@section('title' , 'Custom Iron-On Patches for Jackets, Hats, and Bags')
@section('description' , 'Express yourself and grab attention with our premium custom iron-on patches that easily apply to your jackets, bags, hats, and clothes and always look fresh.')
@section('meta_keywords'  , 'Custom Iron-On Patches')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/iron-patch-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <!-- LEFT SIDE CONTENT -->
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Design Your Perfect Look with Our <span class="c-text">Custom Iron On Patches</span>
    </h1>
    <p class="ml-4 mt-3">
      With our simple-to-use custom iron on patches, you can showcase your personality. We transform your thoughts into striking, wearable art. Simply press with heat – no sewing is necessary. These patches, made with strong threads and brilliant colors, remain sharp even after regular wear and washing—ideal for bags, jackets, caps, and more. 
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
      <a href="{{route('get-quote')}}" class="btn-order">Buy Iron On Patches in USA!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/iron-patch-header.webp') }}" 
         alt="Custom Iron On Patches" title="Custom Iron On Patches"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Bold and Bright Custom Iron On Patches That Truly Wow</h3>
     <a href="{{route('get-quote')}}" class="hidden md:block bg-btn px-6 py-2 rounded " title="Get free quote for bullion patches">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/iron-patch1.webp')}}"
          alt="iron patches"
          title="iron patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/iron-patch2.webp')}}"
          alt="iron patches"
          title="iron patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/iron-patch3.webp')}}"
          alt="iron patches"
          title="iron patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/iron-patch4.webp')}}"
          alt="iron patches"
          title="iron patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/iron-patch5.webp')}}"
          alt="iron patches"
          title="iron patches"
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
							Custom Embroidered Iron-On Patches USA That Combine Style and Strength</h2>
              <p class="text-base text-black">
                Do you want to personalize your clothes, jackets, bags, and hats? Well, then, this is the right place for you. We create custom embroidered iron-on patches that can be easily applied without any hassle with a household iron. There is no need to sew them. Our patches are crafted from premium-quality materials and colors that do not fade even after multiple washes and daily wear.
              </p>
              <p class="text-base text-black my-2">
                Moreover, our embroidered iron-on patches are suitable for different purposes, whether you need them for your company logo or sports team. They do not peel off or fray, and maintain their vibrancy and freshness. Our team works with you to customize your iron patches according to your preferences. Everything, from colors to shape and size, is selected by you. You can also order <a href="{{route('velcro-patches')}}" class="link-stiling" bis_skin_checked="1">Velcro patches</a> and <a href="{{route('uniform-patches')}}" class="link-stiling" bis_skin_checked="1">uniform patches</a> on our platform.
              </p>
              <p class="text-base text-black">
                In case you are not sure about the design, we have got you. We offer expert advice and help you realize your ideas into wonderful custom iron on logo patches that are sure to turn heads. We provide free mockups and expedited delivery services to ensure a seamless and easy process for you. With us, you can upgrade your look at affordable prices and with excellent quality. 
              </p>

					</div>
					<div class="" bis_skin_checked="1">
						<img src="{{asset('images/iron-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Custom Embroidered Iron-On Patches USA" title="Custom Embroidered Iron-On Patches USA">
					</div>
				</div>
			</div>
	</div></section>
<section class="overflow-hidden mb-4">
<div class="container px-5 mx-auto py-8" bis_skin_checked="1">
<div class="mx-4 lg:mx-12" bis_skin_checked="1">
	<div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-x-8" bis_skin_checked="1">
		<div class="order-last lg:order-first" bis_skin_checked="1">
			<img src="{{asset('images/iron-patches2.webp')}}" alt="Custom Iron On Logo Patches" title="Custom Iron On Logo Patches" class="mx-auto w-[600px] mt-8">
		</div>
		<div bis_skin_checked="1">
			<h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
				Make Every Outfit Unforgettable with Our Custom Iron On Logo Patches </h2>
			<p class="text-base text-black">
  Iron-on patches make statements and are not only decorations. Our custom iron-on patches help you express yourself, whether you're promoting your brand or showcasing your style. Our embroidered iron on patches for clothes are created with fine stitching, good quality threads, and striking colors. There is no need for needles and sewing kits. A few seconds of heat, and the patch gets attached to your jacket, bag, clothes, or hat.
			</p>
			<p class="text-base text-black my-2">
  Through strong visuals, textured threads, and smooth finishes, we help people and businesses share their stories. Our iron-on backing is made to last for years. These patches can be put on quickly and stay in place. They can withstand harsh conditions such as rain, sun, and regular washing. In addition, you can make it even more creative by going for trendy colors, shapes, and glow-in-the-dark threads.
			</p>
			<p class="text-base text-black">
  For customers who value sustainability, we offer environmentally friendly options using recycled threads and low-impact adhesives while maintaining quality. It does not matter whether you want a single piece or a hundred, because we make sure there is no compromise on quality. Apart from iron patches, we craft eye-catching <a href="{{route('name-patches')}}" class="link-stiling" bis_skin_checked="1">name patches</a> and <a href="{{route('pvc-patches')}}" class="link-stiling" bis_skin_checked="1">PVC patches</a> as well.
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
        Design Your Iron-On Patch with Any Design Of Your Choice
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-iron.webp')}}"
          alt="Design Your Iron-On Patch"
          title="Design Your Iron-On Patch"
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
            We begin with premium materials made to endure—ideal for daily use. Our custom iron-on patches maintain their color, texture, and brightness over time.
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
            Our iron-on patches feature strong backing choices for secure attachment. You just have to press with heat, and it stays securely in place.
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
          <img src="{{asset('images/iron-testimonial1.webp')}}" loading="lazy" alt="Jackson" title="Jackson">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Jackson</h4>
          <p class="">
            “I was surprised by the quality of the bespoke iron-on patches I placed for my company. They were easily attached by a home iron and remained in place after several washes. Loved them!”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/iron-testimonial2.webp')}}" loading="lazy" alt="Lisa" title="Lisa">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Lisa</h4>
          <p class="">
            “These patches were used on the caps of our sports team, and they gave a very professional look. The adhesive held firmly even during outside activities, and the colors were brilliant. I am truly impressed!”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/iron-testimonial3.webp')}}" loading="lazy" alt="Arthur" title="Arthur">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Arthur</h4>
          <p class="">
            “I had a design concept, but didn't know how it would look. Their team assisted in refining it, and the outcome exceeded my expectations. They also shipped rapidly, and the application was really easy.”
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
      <h2 class="text-3xl font-bold mb-4 text-white">Design Your Iron-On Patch Today!</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
        Share your ideas and vision with our creative design team. We will transform your concept into a fantastic iron-on patch design that adheres easily to your clothes and accessories.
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
        src="{{ asset('images/iron-patch-cta.webp') }}" 
        alt="Design Your Iron-On Patch Today!" title="Design Your Iron-On Patch Today!"
        loading="lazy" 
        width="315px"
        height="315px"
        class="max-w-md object-contain object-right"
      />
    </div>

  </div>
</div>




@endsection