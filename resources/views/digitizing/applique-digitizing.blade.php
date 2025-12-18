@extends('include.main')
@section('title' , 'Applique Digitizing Services for Custom Embroidery Designs')
@section('description' , 'You can trust Embroidered Patches Maker for applique digitizing services in USA. We are here to help you bring your designs to life with precision and care.
')
@section('meta_keywords'  , ' Applique Digitizing Services')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/applique-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Embroidered Patches Maker Leading the Way in <span class="c-text">Applique Digitizing Services</span>
    </h1>
    <p class="ml-4 mt-3">
        If you are looking for a digitizing company that can deliver you peak quality standards, you have found the solution. Embroidered Patches maker is a leading company that is proud to have served clients throughout the USA with excellence for over a decade. Contact us to experience the best applique digitizing services at an affordable price.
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
      <a href="{{route('get-quote')}}" class="btn-order">Place Your Order Now!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/applique-header.webp') }}" 
         alt="Applique Digitizing Services" title="Applique Digitizing Services"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">High Standard Applique Digitizing Projects We Managed</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/applique-img1.webp')}}"
          alt="Applique Digitizing"
          title="Applique Digitizing"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/applique-img2.webp')}}"
          alt="Applique Digitizing"
          title="Applique Digitizing"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/applique-img3.webp')}}"
          alt="Applique Digitizing"
          title="Applique Digitizing"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/applique-img4.webp')}}"
          alt="Applique Digitizing"
          title="Applique Digitizing"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/applique-img5.webp')}}"
          alt="Applique Digitizing"
          title="Applique Digitizing"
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
        Get Professional Embroidery Applique Digitizing Services from Expert Digitizers</h2>
        <p class="text-base text-black">
        We have a team of highly experienced digitizers who know the art of creating exceptional artwork. No matter how complex your design is, you can expect to get high-standard work from them. Our experts take pride in handling the most challenging tasks with a commitment to excellence. They have maintained a high success record of delivering work that meets client expectations. We have ensured a smooth process to ensure a smooth completion of work from order placement to final delivery. Our experts are always by your side, providing support and guidance at every step.  What makes us different is our command of all aspects of digitizing services, including but not limited to <a href="{{route('logo-digitizing')}}" class="link-stiling" bis_skin_checked="1">logo digitizing</a>, <a href="{{route('puff-digitizing')}}" class="link-stiling" bis_skin_checked="1">3D puff digitizing</a>, <a href="{{route('cap-digitizing')}}" class="link-stiling" bis_skin_checked="1">cap digitizing</a>, and much more. 
        </p>
        <p class="text-base text-black my-2">
        We understand the complications associated with digitizing applique embroidery. It's not the easiest and demands precision that only comes with experience. That is why we have picked the best experts with extensive experience. Each of our digitizers is carefully selected for their skill and industry experience. This ensures that our clients receive superior designs every time. We are fully equipped to accept all orders, regardless of their complexity and urgency. Reach out to us to transform any artwork into perfect digitized files. 
        </p>
        
            </div>
            <div class="" bis_skin_checked="1">
                <img src="{{asset('images/applique-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Applique Digitizing Services" title="Applique Digitizing Services">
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
                <img src="{{asset('images/applique-patches2.webp')}}" alt="Applique Digitizing Services" title="Applique Digitizing Services" class="mx-auto w-[600px] mt-8">
            </div>
    <div bis_skin_checked="1">
        <h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
        Get Full Range Applique Digitizing Services in USA with Quality Assurance</h2>
        <p class="text-base text-black">
        There are many reasons to choose Embroidered Patches Maker, and among them, quality comes at the top. We are aware that clients pay for professional services, expecting the work to be handled by experts with quality assurance. That is why we have specifically designed our services to provide premium-quality work. We keep up with the latest technological advancements in the industry to deliver the best work every time. To meet the needs of our clients, we provide the best custom applique embroidery designs. All you need to do is let us know your preferred format at the beginning, and our experts will take everything into consideration. 
        </p>
        <p class="text-base text-black my-2">
        You can evaluate the precision we maintain in the work. Each work is brought to completion with perfection, with all the details. Perfection is embedded in our services, so you can rest assured that we will bring your designs to life exactly as you envision them. We maintain high standards and have designed the process with multi-layered quality assurance to ensure that these standards are consistently met for each file. Our expertise goes beyond applique design as we also provide <a href="{{route('vector-art')}}" class="link-stiling" bis_skin_checked="1">vector art conversion</a>, <a href="{{route('business-patches')}}" class="link-stiling" bis_skin_checked="1">business patches</a>, and <a href="{{route('tshirt-embroidery-digitizing')}}" class="link-stiling" bis_skin_checked="1">t-shirt embroidery digitizing services</a> with precision.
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
       Design Your Applique Digitizing Patch Exactly the Way You Imagine
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-applique.webp')}}"
          alt="Design Your Applique Digitizing Patch"
          title="Design Your Applique Digitizing Patch"
          loading="lazy"
          class="w-full h-auto rounded"
          width="580"
          height="391"
        />
      </div>

      <div class="w-full flex flex-col justify-center space-y-6 text-white p-4 text-sm mt-6">
        <div>
          <span class="text-lg font-semibold block mb-5">1. Smooth Edges That Enhance Overall Design Appeal</span>
          <p class="mt-2">
            We offer the best digitizing services for appliques with a clean finish and smooth edges. We carefully map stitch paths to ensure every patch looks refined and perfect.
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Complex Fabric Shapes Digitized with Accuracy</span>
          <p class="mt-2">
            Applique designs often involve stitching around unique fabric and demand precise outline handling. We maintain design integrity at every step to ensure your work reflects beautifully in thread.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Thread and Fabric Harmony in Every Stitch</span>
          <p class="mt-2">
            We design each element with care, which sets us apart from others in the industry. We ensure each stitch complements the fabric layers, resulting in durable designs that are visually rich to grab attention.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Creative Layering for a Multi-Dimensional Look</span>
          <p class="mt-2">
            Applique digitizing is an effective technique to enhance designs by creating a multi-dimensional appearance. We play with fabric textures and layering to ensure your design has added depth that enhances the design.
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
          <img src="{{asset('images/applique-testimonial1.webp')}}" loading="lazy" alt="Adler White" title="Adler White">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Adler White</h4>
          <p class="">
            “I have been getting applique embroidery services from Embroidered Patches Maker for a couple of years now. They always manage to provide work on time. They have speedy experts who keep you updated with the progress. You won't find any other applique digitizing services company in the USA that does that for its customers.”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/applique-testimonial2.webp')}}" loading="lazy" alt="Wilter Smith" title="Wilter Smith">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Wilter Smith</h4>
          <p class="">
            “They have great pricing for their services. They maintain high quality in every work and have been my go-to solution for every digitizing need. I always need work, and the company is the one that can handle any urgent task. I am highly satisfied with their services and recommend them to everyone. ”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/applique-testimonial3.webp')}}" loading="lazy" alt="Sydney Thompson" title="Sydney Thompson">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Sydney Thompson</h4>
          <p class="">
            “Highly professional staff that is always available for their customers. They never fail to impress me and handle each work with perfection. Their pricing is fair, and I would recommend them to anyone looking for the best quality solutions at affordable prices.”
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
  <div class="container mx-aauto px-6 lg:px-28 grid grid-cols-1 lg:grid-cols-2 items-center gap-10 lg:gap-20 relative z-10">
    
    <!-- Left content -->
    <div class="lg:pl-8 mt-5 lg:mt-0 items-center">
      <h2 class="text-3xl font-bold mb-4 text-white">Contact Us</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
        Our best applique digitizing services in the USA are here to help you achieve perfect results every time. Contact us to learn more about our services and to request a quote 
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
        src="{{ asset('images/applique-cta.webp') }}" 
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