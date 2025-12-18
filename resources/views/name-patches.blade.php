@extends('include.main')
@section('title' , 'Premium Custom Name Patches – Perfect for Every Purpose')
@section('description' , 'Showcase your name in style with our eye-catching and durable custom name patches, which combine function, fashion, and personal flair in every stitch.
')
@section('meta_keywords'  , 'Custom Name Patches')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/name-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <!-- LEFT SIDE CONTENT -->
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Upgrade Your Look with Our Stylish <span class="c-text">Custom Name Patches</span>
    </h1>
    <p class="ml-4 mt-3">
      Add a personal touch to your belongings with our high-quality custom name patches. You select the color, shape, size, and style. We design it with precision and creativity to achieve a neat and presentable look. These patches remain in place through regular use and washing.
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
      <a href="{{route('get-quote')}}" class="btn-order">Buy Customized Name Patches!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/name-header.webp') }}" 
         alt="Stylish Custom Name Patches" title="Stylish Custom Name Patches"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Our Sleek and Smart Custom Name Patches That Mix Identity with Style</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded " title="Get free quote for bullion patches">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/name-img1.webp')}}"
          alt="Name patches"
          title="Name patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/name-img2.webp')}}"
          alt="Name patches"
          title="Name patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/name-img3.webp')}}"
          alt="Name patches"
          title="Name patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/name-img4.webp')}}"
          alt="Name patches"
          title="Name patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/name-img5.webp')}}"
          alt="Name patches"
          title="Name patches"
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
              Timeless Embroidery Name Patches That Never Go Out Of Style</h2>
              <p class="text-base text-black">
                Want your name to be noticed? With our unique embroidered name patches, you may display who you are. Whether for your uniform, bag, jacket, or something else, you may wear your name proudly and elegantly. We create name patches for everyone, including employees, students, sports teams, corporations, and leisure groups. You tell us what name or word you want on the patch, and we will make it exactly as you like. You may select your preferred shape, color, size, and font.
              </p>
              <p class="text-base text-black my-2">
                Strong fabric and excellent stitching go into our patches, so they do not fade, peel off, or fray. You could use them every day, and they would still look fresh and new. Additionally, you can order other patches, such as <a href="{{route('pvc-patches')}}" class="link-stiling" bis_skin_checked="1">PVC patches</a> and <a href="{{route('morale-patches')}}" class="link-stiling" bis_skin_checked="1">morale patches</a>, from our platform.
              </p>
              <p class="text-base text-black">
                Our design team is ready to assist you, whether your wish is for something basic or something bold and extraordinary. We will pay attention to your suggestions and implement them to create lovely patches that you will adore. Custom name patches are ideal for displaying a playful nickname, your name, or your job title. Regardless of your preference, we guarantee that your patch will look great. 
              </p>

					</div>
					<div class="" bis_skin_checked="1">
						<img src="{{asset('images/name-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Embroidery Name Patches" title="Embroidery Name Patches">
					</div>
				</div>
			</div>
	</div></section>
  <section class="overflow-hidden mb-4">
		<div class="container px-5 mx-auto py-8" bis_skin_checked="1">
			<div class="mx-4 lg:mx-12" bis_skin_checked="1">
				<div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-x-8" bis_skin_checked="1">
					<div class="order-last lg:order-first" bis_skin_checked="1">
						<img src="{{asset('images/name-patches2.webp')}}" alt="Custom Embroidered Name Patch" title="Custom Embroidered Name Patch" class="mx-auto w-[600px] mt-8">
					</div>
					<div bis_skin_checked="1">
						<h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
							Let Your Name Shine Bright with Our Custom Embroidered Name Patch</h2>
						<p class="text-base text-black">
              Seeking an easy way to incorporate your name into your attire or gear? The best solution would be our personalized name patches. More than just a label, they demonstrate your identity, help you stay organized, and add a personal touch to your daily style. These patches are designed for you, whether you are a waiter, healthcare worker, or need custom name patches military. We assist you in designing name patches that fit your vibe: neat and professional or loud and playful, however you want.
						</p>
						<p class="text-base text-black my-2">
              Want your patch to be more than simply a name? Include colors or symbols that go with your story. Besides being fashionable, our custom embroidered name patches are pretty handy. They give school bags, workwear, sports kits, and uniforms a distinctive touch. They also help individuals recognize you and make your belongings easy to locate.
						</p>
						<p class="text-base text-black">
              In addition, we design high-quality hat patches and jacket patches. Your patch will not wear out quickly, as we use strong fabrics and high-quality threads. We also offer several easy-to-apply backing methods for attaching them that stay put, including custom name patches, iron-on, sew-on, and custom name patches Velcro. You visualize it, and we bring it to life.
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
        Design Your Name Patch with Any Design Of Your Choice
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-name.webp')}}"
          alt="Design Your Name Patch"
          title="Design Your Name Patch"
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
            We begin with premium materials designed to endure – to withstand everyday wear and tear. Our custom name patch maintains its color, texture, and details over time.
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
            Our custom name patches feature strong backing choices. Whether you choose sew-on or iron-on, each one will stay securely in place—no peeling, fraying, or slipping.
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
          <img src="{{asset('images/name-testimonial1.webp')}}" loading="lazy" alt="Jake" title="Jake">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Jake</h4>
          <p class="">
            "I ordered name patches for my entire team, and they exceeded my expectations! They have survived several washes and have not faded yet. Everyone keeps wondering where I got them!”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/name-testimonial2.webp')}}" loading="lazy" alt="Tina" title="Tina">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Tina</h4>
          <p class="">
            “I was looking for a basic name patch for my backpack. The team guided me in making it just fit. It has remained intact throughout all my travels. Truly impressed!”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/name-testimonial3.webp')}}" loading="lazy" alt="Tyler" title="Tyler">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Tyler</h4>
          <p class="">
            “Ordered patches for my friends with their names and favorite colors. They look adorable on their bags and jackets. I absolutely love the quality. Great job!”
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
      <h2 class="text-3xl font-bold mb-4 text-white">Create Your Name Patch Today!</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
        Get in touch with our expert designers and share your design with us. Our team will help you select the material, size, shape, and backing options that best suit your needs.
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
        src="{{ asset('images/name-cta.webp') }}" 
        alt="Create Your Name Patch Today!" title="Create Your Name Patch Today!" 
        loading="lazy" 
        width="315px"
        height="315px"
        class="max-w-md object-contain object-right"
      />
    </div>

  </div>
</div>




@endsection