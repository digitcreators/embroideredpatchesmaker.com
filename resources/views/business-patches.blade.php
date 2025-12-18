@extends('include.main')
@section('title' , 'Premium Custom Business Patches for Professional Branding')
@section('description' , 'Create a professional look with our Custom Business Patches designed for durability, quality, and style that perfectly represent your brand’s identity.
')
@section('meta_keywords'  , 'Custom Business Patches')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/business-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <!-- LEFT SIDE CONTENT -->
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Elevate Your Brand Image with Our Expert <span class="c-text">Custom Business Patches</span>
    </h1>
    <p class="ml-4 mt-3">
      We create the finest custom embroidered business patches using premium-quality threads. We only use high-quality stitch counts to give the patches a realistic feel that makes them stand out. With us, you can customize your business patches to your preferred colors and shapes, and we ensure that the finished product meets your expectations.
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
      <a href="{{route('get-quote')}}" class="btn-order">Place An Order Now!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/business-header.webp') }}" 
         alt="Custom Business Patches" title="Custom Business Patches"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Premium Quality Business Patches We Delivered</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded ">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/business-img1.webp')}}"
          alt="Business patches"
          title="Business patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/business-img2.webp')}}"
          alt="Business patches"
          title="Business patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/business-img3.webp')}}"
          alt="Business patches"
          title="Business patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/business-img4.webp')}}"
          alt="Business patches"
          title="Business patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/business-img5.webp')}}"
          alt="Business patches"
          title="Business patches"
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
              Make Your Brand Stand Out with Our Custom Business Patches</h2>
              <p class="text-base text-black">
                In today's competitive market, standing out is essential, and custom business patches are powerful to help you do that. They are underrated yet powerful enough to bring your business to light. We help you build your identity with stylish patches that are both attractive and stylish. We handle the work with precision and customize the patches to meet your exact specifications. You can feature your company logo or request unique designs for your business. Our experts will get back to work to handle everything from concept to creation. We give your business a recognizable identity with detailed work that speaks volumes about your professionalism. 
              </p>
              <p class="text-base text-black my-2">
                Our expertly crafted patches are incredibly durable, so they can be worn for daily wear. Along with taking great care of the appearance of the patches, we also ensure they are resistant to repeated washing. You can expect them to remain sharp and last as each is crafted with premium quality material. These patches foster a sense of loyalty, and your employees wearing them can feel part of something bigger. Customers also notice them, and we guarantee they won't be able to stop themselves from complimenting. You can also get <a href="{{route('name-patches')}}" class="link-stiling" bis_skin_checked="1">name patches</a>, <a href="{{route('pvc-patches')}}" class="link-stiling" bis_skin_checked="1">PVC patches</a>, and <a href="{{route('iron-patches')}}" class="link-stiling" bis_skin_checked="1">iron-on patches</a> from us.
              </p>
             
					</div>
					<div class="" bis_skin_checked="1">
						<img src="{{asset('images/business-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Custom Business Patches" title="Custom Business Patches">
					</div>
				</div>
			</div>
	</div></section>
  <section class="overflow-hidden mb-4">
		<div class="container px-5 mx-auto py-8" bis_skin_checked="1">
			<div class="mx-4 lg:mx-12" bis_skin_checked="1">
				<div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-x-8" bis_skin_checked="1">
					<div class="order-last lg:order-first" bis_skin_checked="1">
						<img src="{{asset('images/business-patch2.webp')}}" alt="Custom Business Patches" title="Custom Business Patches" class="mx-auto w-[600px] mt-8">
					</div>
					<div bis_skin_checked="1">
						<h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
							Personalized Business Patches Offering Cost-Effective Branding Solutions</h2>
						<p class="text-base text-black">
              At Embriodeed Patches Maker, we offer the best custom patches at competitive prices. You can request that we create patches in any shape or size, and we promise not to drain your pockets. We don't overcharge you for intricate designs and ensure you get the best affordable solutions for your business from us. This means you can create your ultimate accessory with us. We give you the option, including every type of patch from iron-on business patches to sew-on business patches. These patches are great for clothing and can be a great way to express your brand. The beauty of our custom business patches is that they can be worn on nearly anything.
						</p>
						<p class="text-base text-black my-2">
              We are mainly approached for logo patches for businesses. Our experts with wide experience in handling such orders never fail to deliver quality with each patch. They work closely with you to better understand your brand and bring your logos to life. We have also handled bulk orders for corporate patches at reasonable prices. This is the reason why we are preferred by anyone looking for affordable solutions without compromise on quality. Our cost-effective quality solutions are not limited to business patches, as we also handle <a href="{{route('jacket-patches')}}" class="link-stiling" bis_skin_checked="1">jacket patches</a>, <a href="{{route('military-patches')}}" class="link-stiling" bis_skin_checked="1">military patches</a>, and <a href="{{route('name-patches')}}" class="link-stiling" bis_skin_checked="1">name patches</a> at reasonable prices.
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
       Design Your Business Patch Exactly the Way You Imagine
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-business.webp')}}"
          alt="Design Your Business Patch"
          title="Design Your Business Patch"
          loading="lazy"
          class="w-full h-auto rounded"
          width="580"
          height="391"
        />
      </div>

      <div class="w-full flex flex-col justify-center space-y-6 text-white p-4 text-sm mt-6">
        <div>
          <span class="text-lg font-semibold block mb-5">1. Professional Appeal That Enhances Brand Recognition</span>
          <p class="mt-2">
            Custom business patches can be used as branding essentials. These pieces add a layer of professionalism that instantly enhances the image of your company. We provide powerful and detailed patches that customers notice.
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Custom Shapes and Sizes That Fit Your Vision Perfectly</span>
          <p class="mt-2">
            We cater to any shape and size and are aware that each business is unique. We put effort into tailoring each patch to your specifications so you can get what you wish for. 
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Color Accuracy That Keeps Your Brand Consistent</span>
          <p class="mt-2">
            We use precision color matching to ensure your business patches stay true to your logo and designs. Each thread is carefully selected to match your visual identity, ensuring it remains consistent. 
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Multi-Use Application for Versatile Brand Promotion</span>
          <p class="mt-2">
            Our team caters to every patch-crafting need. With our services by your side, you will understand that patches can be used on hats, bags, and even retail merchandise. These help you promote your brand more effectively.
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
          <img src="{{asset('images/business-testimonial1.webp')}}" loading="lazy" alt="Lisa Hudson" title="Lisa Hudson">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Lisa Hudson</h4>
          <p class="">
            “I have never worked with such a responsible team that responds faster and delivers work on time. The team provided great services, and they have the fastest turnaround. Contrary to other service providers that keep you waiting, Embroidered Patches Maker exceeded expectations with prompt communication and reliable work delivered on time.”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/business-testimonial2.webp')}}" loading="lazy" alt="George Toby" title="George Toby">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">George Toby</h4>
          <p class="">
            “I needed business patches for shirts, and I am glad I chose this company for the services. The work they provided was great, and the prices were fair. Patches came in quicker than expected, which was a huge relief. I will definitely order again.”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/business-testimonial3.webp')}}" loading="lazy" alt="Tony Shelby" title="Tony Shelby">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Tony Shelby</h4>
          <p class="">
            “I have been a regular customer of Embroidered Patches Maker. I am always satisfied with the work they deliver and was especially impressed with the business name patches I received from them recently. The finishing was flawless, and my team loved it.”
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
      <h2 class="text-3xl font-bold mb-4 text-white">Contact Us</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
        Get premium custom business patches with expert craftsmanship at unbeatable prices. Trust Embroidered Patches Maker to bring your brand to life with quality ensured in every stitch.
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
        src="{{ asset('images/business-cta.webp') }}" 
        alt="Contact Us" title="Contact Us" 
        loading="lazy" 
        width="315px"
        height="315px"
        class="max-w-md object-contain object-right"
      />
    </div>

  </div>
</div>




@endsection