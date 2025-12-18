@extends('include.main')
@section('title' , 'Custom Fire Department Patches for Durable & Quality Designs')
@section('description' , 'Get high-quality custom fire department patches made to your exact design. Order customized fire department patches with low minimums at affordable pricing.
')
@section('meta_keywords'  , ' Custom Fire Department Patches')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/fire-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <!-- LEFT SIDE CONTENT -->
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Show Your Department Pride With Our Best <span class="c-text">Custom Fire Department Patches</span>
    </h1>
    <p class="ml-4 mt-3">
      With a name trusted by fire departments across the nation, Embroidered Patch Makers takes pride in creating fire department patches that represent honor and strength. Our patches reflect exceptional quality, durability, and precision, crafted to last as long as the brave firefighters who proudly wear them.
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
    <img src="{{ asset('images/fire-header.webp') }}" 
         alt="Best Custom Fire Department Patches" title="Best Custom Fire Department Patches"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Top-Notch Fire Department Patches We Made</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded " >
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/fire-img1.webp')}}"
          alt="Fire Department patches"
          title="Fire Department patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/fire-img2.webp')}}"
          alt="Fire Department patches"
          title="Fire Department patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/fire-img3.webp')}}"
          alt="Fire Department patches"
          title="Fire Department patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/fire-img4.webp')}}"
          alt="Fire Department patches"
          title="Fire Department patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/fire-img5.webp')}}"
          alt="Fire Department patches"
          title="Fire Department patches"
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
              Trusted quality made for the Best Embroidered Fire Department Patches</h2>
              <p class="text-base text-black">
                At Embriodered Patch Maker, we know fire department patches are an important part of the uniform. It represents what they stand for, and that is why we are here to help you provide robust solutions. We allow our clients to create their own custom versions that we effectively turn into a patch that meets the firefighter standards. We offer a wide variety of designs commonly used in firefighting departments. From intricate designs, such as the classic Maltese cross, to basic oval or rectangular shapes that resemble a badge, we handle everything. We also cater to traditional symbols.
              </p>
              <p class="text-base text-black my-2">
                You can get a patch that includes a fireman's hat, engine, ladder, and any equipment related to the fire department. We have got you covered as we cater to every shape and size. Our team of experts is always there to bring your vision to life. We are particular about the quality of every patch, which is why we craft each patch with durable material that stands the heat. We provide robust solutions to our rescue teams, ensuring their uniforms reflect the pride they bring to the job. Our durable solutions are not limited to fire department patches, as we also provide the best durable custom patches for <a href="{{route('motorcycle-patches')}}" class="link-stiling" bis_skin_checked="1">motorcycles</a>, <a href="{{route('soccer-patches')}}" class="link-stiling" bis_skin_checked="1">soccer</a>, <a href="{{route('business-patches')}}" class="link-stiling" bis_skin_checked="1">business</a>, and many more.
              </p>
             
					</div>
					<div class="" bis_skin_checked="1">
						<img src="{{asset('images/fire-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Fire Department Patches" title="Fire Department Patches">
					</div>
				</div>
			</div>
	</div></section>
  <section class="overflow-hidden mb-4">
		<div class="container px-5 mx-auto py-8" bis_skin_checked="1">
			<div class="mx-4 lg:mx-12" bis_skin_checked="1">
				<div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-x-8" bis_skin_checked="1">
					<div class="order-last lg:order-first" bis_skin_checked="1">
						<img src="{{asset('images/fire-patch2.webp')}}" alt="Fire Department Patches" title="Fire Department Patches" class="mx-auto w-[600px] mt-8">
					</div>
					<div bis_skin_checked="1">
						<h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
							Best Fire Department Patch Maker Offering Hassle-Free Process</h2>
						<p class="text-base text-black">
              Ordering your fire department patches is as easy as a few clicks with Embroidered Patches Maker. We never let our clients go through a hectic process to place their order. We never make them wait, regardless of the quantity in their order. All you have to do is select the design that you would like to feature on the uniforms. If you haven't decided on the design, we can assist you in that as well. Just let us know the design requirements or design by filling out the form on our website. We will know what quantity you want to offer a price quote. We handle every quantity order as we place no minimum restrictions on our clients. Moreover, we promise our price quote will be reasonable regardless of the order quantity. 
						</p>
						<p class="text-base text-black my-2">
              Once you fill out the form, our experts will be in touch to discuss any modifications that may be necessary to ensure you end up with the best custom patches possible. Once this is done, our team will work on the patch and send you a free sample. If you approve it, we can move toward production, and you will be receiving the exact patch that you approved. We also provide easy solutions for <a href="{{route('pvc-patches')}}" class="link-stiling" bis_skin_checked="1">PVC</a>, <a href="{{route('velcro-patches')}}" class="link-stiling" bis_skin_checked="1">velcro</a>, and <a href="{{route('uniform-patches')}}" class="link-stiling" bis_skin_checked="1">uniform patches</a>.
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
       Design Your Fire Department Patch Exactly the Way You Imagine
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-fire.webp')}}"
          alt="Design Your Fire Department Patch"
          title="Design Your Fire Department Patch"
          loading="lazy"
          class="w-full h-auto rounded"
          width="580"
          height="391"
        />
      </div>

      <div class="w-full flex flex-col justify-center space-y-6 text-white p-4 text-sm mt-6">
        <div>
          <span class="text-lg font-semibold block mb-5">1. Built Tough to Endure Heat, Wear & Wash</span>
          <p class="mt-2">
            Firefighter gear faces extreme conditions, and your uniform patch is no exception. It should be made to withstand intense environments. Our custom embroidered fire department patches are specifically made with quality materials that hold up against heat without fading.
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Precise Stitching That Captures Every Detail</span>
          <p class="mt-2">
            We work with precision and pay attention to every detail to bring your design to life. Every element in the patch is crafted with relevance to the firefighting department and stitched with accuracy. 
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Custom Shapes That Reflect Your Department Identity</span>
          <p class="mt-2">
            We are the best custom fire department patches maker for offering a wide variety in shape and size. Our expertly crafted designs never fail to match your department's designs. We have a wide collection, and our clients can choose as per their needs.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. No Minimum Orders with Fast Turnaround Times</span>
          <p class="mt-2">
            We cater to every quantity, even if it's a single patch. We never impose minimum order requirements on our clients and make sure they get the work fast and with perfection.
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
<h3 class="text-3xl font-bold text-black text-center pt-6">
  Customer Endorsements That Prove Our Patch Perfection
</h3>
</div>
 <div class="carousel mt-4">
    <!--  <div class="carousel-controls">-->
    <!--  <span class="carousel-control" onclick="$('.carousel').carousel('prev')">❮</span>-->
    <!--  <span class="carousel-control" onclick="$('.carousel').carousel('next')">❯</span>-->
    <!--</div>-->
        <div class="carousel-item">
          <img src="{{asset('images/fire-testimonial1.webp')}}" loading="lazy" alt="Jason Monroe" title="Jason Monroe">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Jason Monroe</h4>
          <p class="">
            “We ordered patches for our department's new uniforms, and I am glad I decided to choose Embroidered Patch Maker. They proved to be the best by providing finely crafted, detailed patches with flawless stitching. The details were noticeable, and the department crew was so happy with the results.”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/fire-testimonial2.webp')}}" loading="lazy" alt="Mark Romero" title="Mark Romero">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Mark Romero</h4>
          <p class="">
            “I was looking for an affordable fire department patch designer and easily found the website on Google. Their pricing is noticeably lower than others, and the best part is that they even handle small orders with the same cost-effective prices. It was such a relief to find the one I was looking for, and I was in much relief when I got the designs that were precise.”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/fire-testimonial3.webp')}}" loading="lazy" alt="Thomas White" title="Thomas White">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Thomas White</h4>
          <p class="">
            “The team made everything feel easy from start to finish. We needed patches with raised letters and some intricate artwork. After trying so many custom fire department patches manufacturers with unsatisfactory results, we bumped into Embroidered Patch Makers, and they really brought our vision to life. The work was detailed and exactly as we wanted. Highly recommended.”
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
      <h2 class="text-3xl font-bold mb-4 text-white">Choose Embroidered Patches Maker for the Best Custom Firefighter Patches in US</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
        Choose Embroidered Patches Maker for the best custom firefighter patches in the US. We specialize in custom fire department patches in bulk, while catering to small quantity orders.  We ensure each piece reflects precision and is made to last.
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
        src="{{ asset('images/fire-cta.webp') }}" 
        alt="Choose Embroidered Patches Maker" title="Choose Embroidered Patches Maker" 
        loading="lazy" 
        width="315px"
        height="315px"
        class="max-w-md object-contain object-right"
      />
    </div>

  </div>
</div>




@endsection