@extends('include.main')
@section('title' , 'Expert Logo Digitizing Service for Embroidery Use')
@section('description' , 'Embroidered Patches Maker is a leading company that provides the best logo digitizing services. We have solutions for all your logo digitizing needs.
')
@section('meta_keywords'  , 'Logo Digitizing Service')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/logo-digi-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <!-- LEFT SIDE CONTENT -->
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Transform Your Designs with Our Expert <span class="c-text">Logo Digitizing Service</span> in US
    </h1>
    <p class="ml-4 mt-3">
      Embroidered Patches Maker provides quality professional digitizing services to all industries. In order to meet your exquisite logo digitizing needs, we have a team of the most qualified online logo digitizers in USA. Over the years, we have been a top choice for businesses in the USA, specializing in converting your artwork into a digital format.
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
      <a href="{{route('get-quote')}}" class="btn-order">Hire Our Services Now!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/logo-digi-header.webp') }}" 
         alt="Logo Digitizing Service in US" title="Logo Digitizing Service in US"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">High Quality Logo Digitizing Projects We Handled</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/logo-digi-img1.webp')}}"
          alt="Logo Digitizing"
          title="Logo Digitizing"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/logo-digi-img2.webp')}}"
          alt="Logo Digitizing"
          title="Logo Digitizing"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/logo-digi-img3.webp')}}"
          alt="Logo Digitizing"
          title="Logo Digitizing"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/logo-digi-img4.webp')}}"
          alt="Logo Digitizing"
          title="Logo Digitizing"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/logo-digi-img5.webp')}}"
          alt="Logo Digitizing"
          title="Logo Digitizing"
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
              Affordable and Professional Logo Digitizing Service in USA</h2>
              <p class="text-base text-black">
                Every business must have a logo as part of its marketing. Businesses use logos for various purposes, including but not limited to websites, brochures, t-shirts, and many more. Your business will have a distinct identity if it has an exclusive logo that reflects the refined look of your brand. Embroidered Patches Maker ensures that your logo remains attractive and scalable for all marketing purposes. We pay special attention to details to deliver the best product to you in the form of a logo. And the best part is, you can avail the services at affordable prices with maximum benefits through our logo digitizing service in the USA.
              </p>
              <p class="text-base text-black my-2">
                We have a team of experts who pay special attention to the curves and text to ensure each price has a smooth finish. They are perfectly made and scalable to use on caps, jackets, sleeves, and shirts. We specialize in assisting businesses and individuals with all their logo digitizing needs. We promise not to overburden you with hefty price tags, offering exceptional services at affordable prices. We have consistently delivered the highest standards of service for over a decade, always striving for excellence. Our services are suited for every business, and our pricing is also affordable for other services, including <a href="{{route('applique-digitizing')}}" class="link-stiling" bis_skin_checked="1">applique digitizing</a>, <a href="{{route('vector-art')}}" class="link-stiling" bis_skin_checked="1">vector art conversion</a>, and <a href="{{route('jacket-back-digitizing')}}" class="link-stiling" bis_skin_checked="1">jacket back digitizing</a>.
              </p>
             
					</div>
					<div class="" bis_skin_checked="1">
						<img src="{{asset('images/logo-digi-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Logo Digitizing Service in USA" title="Logo Digitizing Service in USA">
					</div>
				</div>
			</div>
	</div></section>
  <section class="overflow-hidden mb-4">
		<div class="container px-5 mx-auto py-8" bis_skin_checked="1">
			<div class="mx-4 lg:mx-12" bis_skin_checked="1">
				<div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-x-8" bis_skin_checked="1">
					<div class="order-last lg:order-first" bis_skin_checked="1">
						<img src="{{asset('images/logo-digi-patches2.webp')}}" alt="Logo Digitizing Service in USA" title="Logo Digitizing Service in USA" class="mx-auto w-[600px] mt-8">
					</div>
            <div bis_skin_checked="1">
                <h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
                    Experience Lightning-Fast Quality with Our Best Logo Digitizing Service </h2>
                <p class="text-base text-black">
                We offer you the relief of the fastest turnaround so you don't have to go through the frustration cycle. Getting logo digitizing services online can be full of risks, with service providers often delivering low-standard work at the last minute. This leaves clients with monetary and time loss. We offer reliable services with the fastest turnaround. We have expert designers who can handle any complex logo digitizing task with lightning speed. Our experts strive to provide you with the work on time. We have consistently delivered work on time. Our process is simple, as it only requires you to send us the task requirements. Once this is done, you will collaborate with our experts who will be responsible for bringing your vision to life.
                </p>
                <p class="text-base text-black my-2">
                Our experts will evaluate the requirements and discuss the process with you, offering you valuable insights regarding our process. They are talented graphic designers, so you can get suggestions on your logo design if you haven't decided on your logo or are not satisfied with your current one. You can receive information on what is feasible for conversion, and our team will promptly provide a sample. You can request edits for the sample, and once it's approved, it will proceed to production. We have the same process for <a href="{{route('chenille-digitizing')}}" class="link-stiling" bis_skin_checked="1">chenille digitizing</a>, <a href="{{route('vector-art')}}" class="link-stiling" bis_skin_checked="1">vector art</a>, and <a href="{{route('cap-digitizing')}}" class="link-stiling" bis_skin_checked="1">cap digitizing</a>.
                </p>
                
            </div>
				</div>
			</div>
	</div>
	</section>
	
 @include('include.counter-2')

 @include('include.featured-section')


<section class="py-12 bg-section">
  <div class="mx-auto px-4">
    <div class="flex flex-col items-center text-center text-white">
      <h2 class="text-3xl font-bold ">
       Design Your Logo Digitizing Patch Exactly the Way You Imagine
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-logo-digi.webp')}}"
          alt="Design Your Logo Digitizing Patch"
          title="Design Your Logo Digitizing Patch"
          loading="lazy"
          class="w-full h-auto rounded"
          width="580"
          height="391"
        />
      </div>

      <div class="w-full flex flex-col justify-center space-y-6 text-white p-4 text-sm mt-6">
        <div>
          <span class="text-lg font-semibold block mb-5">1. Precision Stitch Mapping That Preserves Every Detail</span>
          <p class="mt-2">
            Our experts put in the hard work to ensure each logo is accurately translated into a perfect stitch. Every curve and line is handled with great care to retain the clarity of your original artwork.  
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Personalized Stitch Density for Every Fabric Type</span>
          <p class="mt-2">
            We understand that different fabrics need different treatments. That is why we adjust stitch types, along with other requirements, to match your specific needs. This results in a clean and flawless finish. 
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Consistent Scaling Without Losing Design Integrity</span>
          <p class="mt-2">
            We provide embroidery logo digitizing with scalability in mind. Our files maintain the perfect balance of visual balance across all sizes so that you reflect your identity, which looks sharp wherever it is applied. 
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Rigorous Quality Checks Before Delivery</span>
          <p class="mt-2">
            Before any file leaves our studio, it is passed through quality inspection. We test each file for trimming and machine compatibility. With our digitizing services, you can expect a smooth process that runs smoothly.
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
          <img src="{{asset('images/logo-digi-testimonial1.webp')}}" loading="lazy" alt="Willter Carter" title="Willter Carter">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Willter Carter</h4>
          <p class="">
            “I have been getting benefits from their services for a couple of years now, and the experience has been awesome. Embroidered Patches Maker is my go-to logo digitizing service company, as they offer the best pricing and ensure quality.”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/logo-digi-testimonial2.webp')}}" loading="lazy" alt="Abigail Sheldon" title="Abigail Sheldon">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Abigail Sheldon</h4>
          <p class="">
            “Embroidered Patches Maker has always been quick with orders, which is why I never go anywhere. They always amaze me with such detailed work that always exceeds expectations. They deliver work on time with a process that allows you to get involved and get the product exactly as you want it.”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/logo-digi-testimonial3.webp')}}" loading="lazy" alt="Penny Williams" title="Penny Williams">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Penny Williams</h4>
          <p class="">
            “I reached out to this logo digitizing company for logo digitizing for the embroidery of a complex design. They turned the intricate design into an exact logo that was smooth and easy to apply to shirts. The team guided me well, and I am definitely going to get their services for the future. ”
          </p>
          
        </div>
       </div>
    </div>   
    <div class="mb-6 mx-2 block justify-center flex gap-2">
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
        Are you ready to get started with our online logo digitizing services? Reach out to our team today for expert assistance and expect to receive the best services at a reasonable price.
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
        src="{{ asset('images/logo-digi-cta.webp') }}" 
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