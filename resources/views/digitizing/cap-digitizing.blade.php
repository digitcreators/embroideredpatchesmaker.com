@extends('include.main')
@section('title' , 'Custom Cap Digitizing Services for Premium Embroidery Output')
@section('description' , 'Get cap digitizing service from Embroidered Patches Maker. We have experts on our team who give a sparkly touch to your product with the best services.
')
@section('meta_keywords'  , 'Cap Digitizing Services')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/cap-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <!-- LEFT SIDE CONTENT -->
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Experience Perfection with Our Best <span class="c-text">Cap Embroidery Digitizing</span> in USA
    </h1>
    <p class="ml-4 mt-3">
        Get ready to be amazed with our killer customized cap digitizing services. Serving as a top-notch cap embroidery digitizing firm in the USA, we possess the expertise to turn your awesome designs into stunning custom digitized embroidery designs. Our experts handle each order with pinpoint accuracy, never failing to impress our clients. 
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
      <a href="{{route('get-quote')}}" class="btn-order">Get Our Services Now!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/cap-header.webp') }}" 
         alt="Cap Embroidery Digitizing in USA" title="Cap Embroidery Digitizing in USA"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Premium Quality Cap Digitizing Designs We Delivered</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/cap-img1.webp')}}"
          alt="Cap Digitizing"
          title="Cap Digitizing"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/cap-img2.webp')}}"
          alt="Cap Digitizing"
          title="Cap Digitizing"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/cap-img3.webp')}}"
          alt="Cap Digitizing"
          title="Cap Digitizing"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/cap-img4.webp')}}"
          alt="Cap Digitizing"
          title="Cap Digitizing"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/cap-img5.webp')}}"
          alt="Cap Digitizing"
          title="Cap Digitizing"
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
        Expert, Eye-Catching Hat Designs by Our Best Cap Digitizing Service in USA</h2>
        <p class="text-base text-black">
        Cap digitizing is a form of art that demands precision handling of curves that can be tricky. We provide the best cap design digitization service with precision, nailing the perfect look every time. Our team has design wizards who know how to turn your designs into captivating embroidery-ready files that complement the cap shape and structure. We effectively cater to classic as well as modern designs in a way that the final show looks like it just rolled off an embroidery machine. Trust our talented crew to turn each hat into a dazzling blend of precision and killer style. 
        </p>
        <p class="text-base text-black my-2">
        We offer a rich array of threads that we skillfully blend to provide a precise combination that perfectly matches your design colors. We personalize each design to give it a sleek appearance. This is a great way to add a personal touch to your projects. We infuse a fresh vibe into every style to elevate your embroidery projects to a high level of elegance. This approach is perfect for those passionate about embroidery for cap digitizing. Our perfect solutions are not limited to cap digitizing as we also handle <a href="{{route('puff-digitizing')}}" class="link-stiling" bis_skin_checked="1">3D puff digitizing</a>, <a href="{{route('chenille-digitizing')}}" class="link-stiling" bis_skin_checked="1">chenille digitizing</a>, and <a href="{{route('tshirt-embroidery-digitizing')}}" class="link-stiling" bis_skin_checked="1">t-shirt embroidery digitizing</a>. 
        </p>
        
            </div>
            <div class="" bis_skin_checked="1">
                <img src="{{asset('images/cap-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Cap Digitizing Service in USA" title="Cap Digitizing Service in USA">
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
                <img src="{{asset('images/cap-patches2.webp')}}" alt="Custom Hat Embroidery Digitizing" title="Custom Hat Embroidery Digitizing" class="mx-auto w-[600px] mt-8">
            </div>
    <div bis_skin_checked="1">
        <h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
            Get the Best Custom Hat Embroidery Digitizing With Maximum Benefits </h2>
        <p class="text-base text-black">
            If you have a hat design in mind and are looking for quality hat digitizing services to bring your ideas to life, reach out to us. Embroidered Patches Maker handles your cap designs with care, providing the best solutions to all your cap digitizing needs. With us, you are choosing to get the best value as we provide the best benefits. We offer you the benefit of affordable pricing with additional discounts so you can get the best value for your investment. You can request any size and shape, and our experts, catering to everything related to digitizing, will be at your service. 
        </p>
        <p class="text-base text-black my-2">
            With our experts by your side throughout the process, you can expect to get the best solutions that go beyond cap digitizing. You can also expect to get the best custom designs that are personalized with precision. We are all about turning your ideas into quality designs that can serve various purposes. Furthermore, we have an easy order placement process to ensure our clients get the services with great convenience. Our experts keep you updated on the tasks and provide the mockups to ensure the final result meets your expectations. Our value-laden services are not limited to cap digitizing as we also handle <a href="{{route('sleeve-digitizing')}}" class="link-stiling" bis_skin_checked="1">sleeve digitizing</a>, <a href="{{route('vector-art')}}" class="link-stiling" bis_skin_checked="1">vector art</a>, and <a href="{{route('logo-digitizing')}}" class="link-stiling" bis_skin_checked="1">logo digitizing</a>.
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
       Design Your Cap Digitizing Patch Exactly the Way You Imagine
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-cap.webp')}}"
          alt="Design Your Cap Digitizing Patch"
          title="Design Your Cap Digitizing Patch"
          loading="lazy"
          class="w-full h-auto rounded"
          width="580"
          height="391"
        />
      </div>

      <div class="w-full flex flex-col justify-center space-y-6 text-white p-4 text-sm mt-6">
        <div>
          <span class="text-lg font-semibold block mb-5">1. Flawless Embroidery Capturing Every Detail</span>
          <p class="mt-2">
            We provide flawless solutions that come out clean. Starting from the base to eliminate distortions, we maintain flawless alignment at every step. 
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. High-Quality Cap Digitizing Services That Stand Out</span>
          <p class="mt-2">
            We use advanced software, along with skillful craftsmanship, to convert your design to embroidery-ready digitals specifically customized for caps. We ensure quality in every work.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Custom Cap Digitizing Services Backed by Design Expertise</span>
          <p class="mt-2">
            We have the expertise to cater to every embroidery style. We digitize with a keen eye for aesthetics so you get fine-tuned designs for your cap. 
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Intricate Designs Replicated with Perfection</span>
          <p class="mt-2">
            Our experts ensure each line is traced perfectly to keep the charm of your design intact. Our expert designers are skilled at designing with the cap surface in mind, so you get perfect results.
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
          <img src="{{asset('images/cap-testimonial1.webp')}}" loading="lazy" alt="Teddy Hudson" title="Teddy Hudson">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Teddy Hudson</h4>
          <p class="">
            “Got the best digitizing embroidery for hats from Embroidered Patches Maker. There can't be a better option than them. They are highly professional in their work and always do a great job. I received the work in no time with such details. They came out on my cap perfectly.”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/cap-testimonial2.webp')}}" loading="lazy" alt="Samantha Wild" title="Samantha Wild">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Samantha Wild</h4>
          <p class="">
            “I am totally satisfied with the services this cap digitizing firm provided. They are the best among all, and I am saying this after getting services from many service providers in the USA. No one comes close to the quality they provide. Their pricing is reasonable, and everything about them is perfect. ”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/cap-testimonial3.webp')}}" loading="lazy" alt="William Crook" title="William Crook">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">William Crook</h4>
          <p class="">
            “It was such a pleasant experience working with the team. The process was smooth, and I was kept updated with multiple mockups. They were very quick to work on my suggestions, and finally received my order, and it is exactly as I wanted.”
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
        Ready to give your brand a major boost? Kickstart your cap digitizing project and get a free quote from us! Hit us up for some cap digitizing magic, and let us make it happen!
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
        src="{{ asset('images/cap-cta.webp') }}" 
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