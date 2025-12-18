@extends('include.main')
@section('title' , 'Get Premium Custom Woven Cotton Labels at Affordable Prices')
@section('description' , 'Embroidered Patches Maker offers the highest quality custom woven cotton labels in the USA. Add a touch of elegance to your creations with expert support.
')
@section('meta_keywords'  , 'Custom Woven Cotton Labels')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/wcl-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Make Your Brand Stand Out with Our Best <span class="c-text">Custom Woven Cotton Labels</span>
    </h1>
    <p class="ml-4 mt-3">
        We are here to help you take your branding to new heights with the best quality woven cotton labels. We have extensive experience in the industry, and with the right knowledge, we can turn any vision into reality. Contact us now to discuss your requirements and get expert solutions for all your label needs.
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
      <a href="{{route('get-quote')}}" class="btn-order">Place Order Now!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/wc-header.webp') }}" 
         alt="Custom Woven Cotton Labels" title="Custom Woven Cotton Labels"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Premium Quality Woven Cotton Labels We Made</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded ">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/wcl-img1.webp')}}"
          alt="Woven Cotton Labels"
          title="Woven Cotton Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/wcl-img2.webp')}}"
          alt="Woven Cotton Labels"
          title="Woven Cotton Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/wcl-img3.webp')}}"
          alt="Woven Cotton Labels"
          title="Woven Cotton Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/wcl-img4.webp')}}"
          alt="Woven Cotton Labels"
          title="Woven Cotton Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/wcl-img5.webp')}}"
          alt="Woven Cotton Labels"
          title="Woven Cotton Labels"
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
        Create Impact with Our Custom Woven Cotton Labels in the USA</h2>
        <p class="text-base text-black">
        Everyone prefers a clean, quality label as it represents aesthetics. Woven cotton labels are mostly used by brands to enhance their image. To cater to this need, we provide the best personalized woven cotton labels in USA. Our woven cotton labels for clothing feel great with a clean and simplified look that reflects elegance. We craft labels with a personalized touch that aligns with your brand identity. With a soft cotton feel and catering to every design need from intricate artwork to simplistic two-color designs, we ensure to make an impact. With your creativity in the hands of our experts, you can rest assured of receiving the best solutions. 
        </p>
        <p class="text-base text-black my-2">
        We not only care about your designs but also care to bring them to perfect completion. Place your order and get ready to be amazed by every detail of our work. We offer you powerful options, and you can check out our samples of previous work to get an idea. Each work shows our dedication and attention to detail. Our services that guarantee impact are not limited to woven cotton labels, as we also provide impactful solutions for <a href="{{route('satin-woven-labels')}}" class="link-stiling" bis_skin_checked="1">satin woven labels</a>, <a href="{{route('screen-printed-labels')}}" class="link-stiling" bis_skin_checked="1">screen printed labels</a>, and many more.
        </p>
       </div>
            <div class="" bis_skin_checked="1">
                <img src="{{asset('images/wcl-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Woven Cotton Labels in the USA" title="Woven Cotton Labels in the USA">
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
                <img src="{{asset('images/wcl-patches2.webp')}}" alt="Woven Cotton Labels in USA" title="Woven Cotton Labels in USA" class="mx-auto w-[600px] mt-8">
            </div>
    <div bis_skin_checked="1">
        <h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
        Get Cheap Woven Cotton Labels in USA with Maximum Benefits</h2>
        <p class="text-base text-black">
        When you choose to get services from Embroidered Patches Maker, you are choosing to get maximum benefits. We have designed our services to provide the best value for our valuable clients. We keep our prices low so you can elevate your brand without any compromise. Along with the benefit of affordability, we offer you the benefit of convenience with an easy order placement process. Our clients go through a hassle-free process that only requires them to submit the requirements. Once our experts receive the requirements, they will get back to you to further discuss the details. 
        </p>
        <p class="text-base text-black my-2">
        Our professionals will evaluate the design and will guide you with the best solutions. Once agreed, you will be provided a mockup. You can request edits, and once they're approved, they will be on the way to production. It's as simple as that. And the benefits don't end here, as we also offer the relief of timely delivery. You can expect to get the work right on time, and we also handle urgent tasks. We also don't impose restrictions with minimum order requirements, as we accept small orders, giving businesses of all sizes access to the best custom products. We also offer value-laden services for <a href="{{route('heat-transfer-labels')}}" class="link-stiling" bis_skin_checked="1">heat transfer labels</a>, <a href="{{route('dye-sublimation-labels')}}" class="link-stiling" bis_skin_checked="1">dye sublimation labels</a>, and many more.
        </p>
    </div>
        </div>
    </div>
</div>
</section>
	
 @include('include.counter-1')

 @include('include.featured-section')


<section class="py-12 bg-section">
  <div class="mx-auto px-4">
    <div class="flex flex-col items-center text-center text-white">
      <h2 class="text-3xl font-bold ">
       Digitize Your Woven Cotton Labels Exactly the Way You Imagine
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-wcl.webp')}}"
          alt="Digitize Your Woven Cotton Labels"
          title="Digitize Your Woven Cotton Labels"
          loading="lazy"
          class="w-full h-auto rounded"
          width="580"
          height="391"
        />
      </div>

      <div class="w-full flex flex-col justify-center space-y-6 text-white p-4 text-sm mt-6">
        <div>
          <span class="text-lg font-semibold block mb-5">1. Raised Finish That Make Designs More Noticeable</span>
          <p class="mt-2">
            The designs on woven cotton labels often go unnoticed. We never let your labels face the same fate, as we use high definition weaving that makes your designs noticeable.
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Intricate Designs Replicated With Perfection</span>
          <p class="mt-2">
            Designs with intricate detailing are not easy to work on. Every line needs to be traced perfectly, and we do exactly that. We ensure the charm of your artwork remains intact.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Soft Texture That Feels as Good as It Looks</span>
          <p class="mt-2">
            With our woven labels, you can bring a soft, natural feel to your designs. We go beyond visual appeal and ensure comfort without any compromise on design clarity.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Long-Lasting Durability for Everyday Wear</span>
          <p class="mt-2">
            Labels often face repeated washing, so it's necessary to make them durable. Our woven cotton designs are made with quality material that retains the look and feel over time.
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
          <img src="{{asset('images/wcl-testimonial1.webp')}}" loading="lazy" alt="Casey Joanna" title="Casey Joanna">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Casey Joanna</h4>
          <p class="">
            “The patches turned out exactly as I wanted them. The best part about their services is the convenience they offer. The team is easy to work with, always ready to offer a reliable helping hand. I had some issues with colors, and they instantly made the edits strictly following my suggestions. ”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/wcl-testimonial2.webp')}}" loading="lazy" alt="Michael Richard" title="Michael Richard">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Michael Richard</h4>
          <p class="">
            “I am impressed by the sense of responsibility they showed throughout the process. I had some minor issues with the first order, and they stepped up quickly to make the fixes. They have been my go-to solution for every label need. ”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/wcl-testimonial3.webp')}}" loading="lazy" alt="Sophia Steward" title="Sophia Steward">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Sophia Steward</h4>
          <p class="">
            “The process was super simple, and it was such a relief to get my small order completed with ease. They delivered my woven cotton labels for clothing quickly, which I wasn't expecting. I just provided them the design with specifications, and they provided the labels just as I mentioned.”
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
        Let us be the game-changing partner to make your business fly high with the best woven cotton labels in USA. Reach out to our experts to get guidance and a price quote.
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
        src="{{ asset('images/wc-cta.webp') }}" 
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