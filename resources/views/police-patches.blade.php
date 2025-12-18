@extends('include.main')
@section('title' , 'Custom Police Patches for Uniforms & Departments')
@section('description' , 'Get durable and professional Custom Police Patches crafted with precision, premium threads, and vibrant colors to showcase pride, honor, and identity.
')
@section('meta_keywords'  , 'Custom Police Patches')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/police-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <!-- LEFT SIDE CONTENT -->
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      <span class="c-text">Custom Police Patches</span> That Honor Pride and Unity
    </h1>
    <p class="ml-4 mt-3">
      Celebrate your team’s spirit with our custom police patches featuring modern textures, fine stitching, and vivid colors. These patches improve team pride and are ideal for memorials, special events, or everyday use. Share your vision with us, and we will design a patch that is more than a symbol.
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
      <a href="{{route('get-quote')}}" class="btn-order"> Hire a Police Patch Designer!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/police-header.webp') }}" 
         alt="Custom Police Patches" title="Custom Police Patches"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Explore Our Comfortable and Reliable Custom Police Uniform Patches</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded ">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/police-img1.webp')}}"
          alt="Police patches"
          title="Police patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/police-img2.webp')}}"
          alt="Police patches"
          title="Police patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/police-img3.webp')}}"
          alt="Police patches"
          title="Police patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/police-img4.webp')}}"
          alt="Police patches"
          title="Police patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/police-img5.webp')}}"
          alt="Police patches"
          title="Police patches"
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
              Custom Law Enforcement Patches That Honor Your Service</h2>
              <p class="text-base text-black">
                Police patches serve as symbols of pride, unity, and service. They are not only pieces, but they also represent the story of every department. If you are looking for a patch to represent yours, then you don't need to search any further. We are here to help you wear your mission with pride with our custom police department patches.
              </p>
              <p class="text-base text-black my-2">
                Our designers create each patch with high-quality materials and care. They work with you to make a patch that matches your department’s identity. You choose size, colors, shape, design, and backing for your patch. We understand that police patches need to remain intact, even in rough use and during outdoor activities such as patrolling streets. So they should be strong enough to hold up under pressure. This is why we use long-lasting threads, strong backing choices like Velcro, and sew-on and fade-resistant colors to ensure these patches stay secure and look fresh.
              </p>
              <p class="text-base text-black">
                In addition to police patches, we also create durable and vibrant <a href="{{route('velcro-patches')}}" class="link-stiling" bis_skin_checked="1">Velcro patches</a> and <a href="{{route('name-patches')}}" class="link-stiling" bis_skin_checked="1">name patches</a>. We are here to make the process smooth and hassle-free. Share your rough sketch or concept with us, and we will take care of everything from design to delivery.
              </p>

					</div>
					<div class="" bis_skin_checked="1">
						<img src="{{asset('images/police-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Law Enforcement Patches" title="Law Enforcement Patches">
					</div>
				</div>
			</div>
	</div></section>
  <section class="overflow-hidden mb-4">
		<div class="container px-5 mx-auto py-8" bis_skin_checked="1">
			<div class="mx-4 lg:mx-12" bis_skin_checked="1">
				<div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-x-8" bis_skin_checked="1">
					<div class="order-last lg:order-first" bis_skin_checked="1">
						<img src="{{asset('images/police-patches2.webp')}}" alt="Police Morale Patches" title="Police Morale Patches" class="mx-auto w-[600px] mt-8">
					</div>
					<div bis_skin_checked="1">
						<h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
							Comfort Meets Courage in Our Personalized Police Morale Patches</h2>
						<p class="text-base text-black">
              Is your department in need of a set of embroidered police patches? Get them from us! Embroidered Patches Maker will handle every aspect of the process, from selecting material, threads, and the type of backing to improve your police patch design. If you already have a patch and would like us to duplicate the design, please share your original sample with us so that we can match it with accuracy.
						</p>
						<p class="text-base text-black my-2">
              Moreover, our patches do not fall off or wear out. They are one of the first things seen by the public, so they need to look presentable to give off a good impression. Besides, we ensure the quality of all patches by inspecting each one before delivering it to you. If you don’t know where to start, no worries. Consult with our experts, and they will collaborate with you to craft something exceptional.
						</p>
						<p class="text-base text-black">
              In addition to police patches, we also offer <a href="{{route('military-patches')}}" class="link-stiling" bis_skin_checked="1">military patches</a> and <a href="{{route('business-patches')}}" class="link-stiling" bis_skin_checked="1">business patches</a> for sale. With us, you'll receive friendly customer support that listens attentively to ensure everything meets your expectations. They will update you regularly, are open to your feedback, and will make sure you are satisfied with the results.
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
       Design Your Custom Police Uniform Patch with Any Design Of Your Choice
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-police.webp')}}"
          alt="Design Your Custom Police Uniform"
          title="Design Your Custom Police Uniform"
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
            We begin with premium materials designed to endure, withstand everyday wear and tear. Our police uniform patches maintain their color, texture, and details over time.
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
            Specially designed for uniforms and tactical gear, our patches feature strong backing choices. Whether you choose sew-on or hook-and-loop, each one ensures reliable attachment and will stay securely in place.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Custom Designs for All Departments and Units</span>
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
          <img src="{{asset('images/police-testimonial1.webp')}}" loading="lazy" alt="Captain Parker" title="Captain Parker">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Captain Parker</h4>
          <p class="">
            “Our police department needed patches for a memorial, and to my surprise, the team did a great job. The patches were delivered on time and are exactly as I wanted them to be. Superb services!”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/police-testimonial2.webp')}}" loading="lazy" alt="Officer Laura" title="Officer Laura">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Officer Laura</h4>
          <p class="">
            “We were not really sure about the design, but they supported us throughout with great ideas. In the end, we received amazing patches that looked professional, sharp, and lasting.”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/police-testimonial3.webp')}}" loading="lazy" alt="Chief William" title="Chief William">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Chief William</h4>
          <p class="">
            “I ordered patches for a new community outreach unit, and they were a hit. Clean stitching, bold colors, and excellent quality. Community members and officers love them!”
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
      <h2 class="text-3xl font-bold mb-4 text-white">Customize Your Police Patch Today!</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
        We are proud to support the brave officers who serve our community. Reach out to our design team to share your ideas, concerns, and suggestions. 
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
        src="{{ asset('images/police-cta.webp') }}" 
        alt="Customize Your Police Patch Today!" title="Customize Your Police Patch Today!" 
        loading="lazy" 
        width="315px"
        height="315px"
        class="max-w-md object-contain object-right"
      />
    </div>

  </div>
</div>




@endsection