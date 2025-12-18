@extends('include.main')
@section('title' , 'Best 3D Embroidery Digitizing Services for Custom Designs')
@section('description' , 'Embroidered Patches Maker offers affordable 3D puff embroidery digitizing services, delivering top-quality stitch-outs with guaranteed results.
')
@section('meta_keywords'  , '3D Embroidery Digitizing Services')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/3D-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Bring Your Designs with Our <span class="c-text">3D Puff Embroidery Digitizing Services</span> in USA
    </h1>
    <p class="ml-4 mt-3">
      At Embroidered Patches Maker, we take immense pride in being the forefront provider of top-tier 3d puff digitizing in USA. We bring your designs to life with remarkable depth and texture that sets your brand apart. Take your embroidery game to the next level with our 3D puff digitizing services.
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
    <img src="{{ asset('images/3D-header.webp') }}" 
         alt="3D Puff Embroidery Digitizing Services" title="3D Puff Embroidery Digitizing Services"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Premium Quality 3D Puff Digitizing Products We Made</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/3d-img1.webp')}}"
          alt="3D Puff Digitizing"
          title="3D Puff Digitizing"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/3d-img2.webp')}}"
          alt="3D Puff Digitizing"
          title="3D Puff Digitizing"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/3d-img3.webp')}}"
          alt="3D Puff Digitizing"
          title="3D Puff Digitizing"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/3d-img4.webp')}}"
          alt="3D Puff Digitizing"
          title="3D Puff Digitizing"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/3d-img5.webp')}}"
          alt="3D Puff Digitizing"
          title="3D Puff Digitizing"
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
        Transform Your Designs with Our Custom 3D Puff Logo Digitizing</h2>
        <p class="text-base text-black">
        We offer the best 3D puff embroidery digitizing in USA, providing you with a dynamic way to enhance your branding. Our services allow you to bring your creative visions to reality. Embroidered Patches Maker specializes in transforming ordinary designs into extraordinary masterpieces that consistently leave a lasting impact. Our team can handle everything from logos to emblems and any artwork. They turn your concepts into beautiful embroidery that captures attention. Our exceptional 3D embroidery digitizing goes beyond the ordinary, thanks to our talented experts who strive to deliver excellence. They have consistently delivered excellence, serving for a decade with quality solutions. 
        </p>
        <p class="text-base text-black my-2">
        We understand the unique challenges our clients face who opt for 3D effects. Achieving the perfect raised look that enhances the design is all about precision, and our experts are adept at maintaining this aspect. They ensure each stitch is strategically placed to achieve the perfect raised look. By paying special attention to fabric type, stitch density, and color combinations, we select the best to create results that consistently exceed expectations. We use the finest material, so you can rest assured that you will get the best results that last. Our quality solutions are not limited to 3D puff digitizing as we also handle <a href="{{route('logo-digitizing')}}" class="link-stiling" bis_skin_checked="1">logo digitizing</a>, <a href="{{route('vector-art')}}" class="link-stiling" bis_skin_checked="1">vector art</a>, and <a href="{{route('chenille-digitizing')}}" class="link-stiling" bis_skin_checked="1">chenille digitizing</a> with precision.
        </p>
        
            </div>
            <div class="" bis_skin_checked="1">
                <img src="{{asset('images/3d-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="3D Puff Logo Digitizing" title="3D Puff Logo Digitizing">
            </div>
        </div>
    </div>
</div>
</section>
<section class="overflow-hidden mb-4">
<div class="container px-5 mx-auto py-8" bis_skin_checked="1">
    <div class="mx-4 lg:mx-12" bis_skin_checked="1">
        <div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-x-8" bis_skin_checked="1">
            <div class="order-last lg:order-first" bis_skin_checked="1">
                <img src="{{asset('images/3d-patches2.webp')}}" alt="3D Puff Logo Digitizing" title="3D Puff Logo Digitizing" class="mx-auto w-[600px] mt-8">
            </div>
    <div bis_skin_checked="1">
        <h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
            Swift 3D Embroidery Digitizing Services for Tight Deadlines</h2>
        <p class="text-base text-black">
        Wind up your search for the best 3D puff digitizing companies because you have found the top one. We are the best in every way, from handling tasks with precision to delivering them on time. We understand the importance of timely delivery and have designed our process to offer quick solutions. Our clients often reach out to us at the last minute, and we cater to their requests in a prompt and efficient manner. We have never mishandled a case, as we have a dedicated team of 3D puff embroidery designers who are committed to serving our clients. 
        </p>
        <p class="text-base text-black my-2">
        We are available 24/7 to provide the best services right when needed. We are the perfect place to go for all your embroidery design needs, as we provide prompt solutions for <a href="{{route('jacket-back-digitizing')}}" class="link-stiling" bis_skin_checked="1">jacket back digitizing</a>, <a href="{{route('vector-art')}}" class="link-stiling" bis_skin_checked="1">vector artwork conversion</a>, <a href="{{route('business-patches')}}" class="link-stiling" bis_skin_checked="1">business patches</a>, and much more. Our team has devoted itself to giving value to each client and fulfilling every need in a timely manner.  We guarantee to deliver an amazing work experience as we have designed our procedure to be simple and convenient. Rest assured, you will get the work as it is in the hands of the most competitive experts with the fastest turnaround.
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
       Design Your 3D Puff Digitizing Patch Exactly the Way You Imagine
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-puff.webp')}}"
          alt="3D Puff Embroidery Digitizing Services"
          title="3D Puff Embroidery Digitizing Services"
          loading="lazy"
          class="w-full h-auto rounded"
          width="580"
          height="391"
        />
      </div>

      <div class="w-full flex flex-col justify-center space-y-6 text-white p-4 text-sm mt-6">
        <div>
          <span class="text-lg font-semibold block mb-5">1. Striking 3D Effect That Demands Attention</span>
          <p class="mt-2">
            Our 3D solutions never get lost in the fabric. We add a bold, raised texture that makes the 3D puff digitized designs stand out with stunning depth. 
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Expert Precision for Complex Designs</span>
          <p class="mt-2">
            Catering to detailed work is our specialization. Our experienced digitizers ensure every curve is perfectly translated into stitch-ready files. We never let your design lose its details in the process.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Customizable Puff Thickness for Unique Results</span>
          <p class="mt-2">
            We understand every brand has its own unique personality. We cater to each request with the best customized solutions that perfectly suit your style.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Durable Results That Last Wash After Wash</span>
          <p class="mt-2">
            Forget about the puff losing its shape. When you opt for our services, you are choosing the best company that uses only quality materials and techniques that stand the test of time. 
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
          <img src="{{asset('images/3d-testimonial1.webp')}}" loading="lazy" alt="Peterson Dave" title="Peterson Dave">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Peterson Dave</h4>
          <p class="">
            “Embroidered Patches Maker is the best 3d puff embroidery company with a fantastic team. They provided the best work, as I received the file exactly as I wanted. Their pricing is transparent, and they asked me repeatedly if I was satisfied with their service.”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/3d-testimonial2.webp')}}" loading="lazy" alt="Collin Brown" title="Collin Brown">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Collin Brown</h4>
          <p class="">
            “I often need designs urgently, and after having so many bad experiences with 3D puff embroidery design digitizing service providers, I found them to be the most reliable. I always had my designs in urgency, and they have never disappointed me with late deliveries. They are always punctual with the delivery. ”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/3d-testimonial3.webp')}}" loading="lazy" alt="Rebecca Eric" title="Rebecca Eric">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Rebecca Eric</h4>
          <p class="">
            “I found the company to be the most affordable. My search for the most affordable 3D puff digitizing services in the USA ended with them, and they are my go-to solution for every printing and digitizing need. I am very pleased with their services and pricing. ”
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
  <div class="container mx-aauto px-6 lg:px-28 grid grid-cols-1 lg:grid-cols-2 items-center gap-10 lg:gap-20 relative z-10">
    
    <!-- Left content -->
    <div class="lg:pl-8 mt-5 lg:mt-0 items-center">
      <h2 class="text-3xl font-bold mb-4 text-white">Contact Us</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
        Place your order with confidence and let our experts amaze you with quality solutions. Trust our expertise and submit your requirements to receive a competitive price quote that won't put a strain on your budget.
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
        src="{{ asset('images/3D-cta.webp') }}" 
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