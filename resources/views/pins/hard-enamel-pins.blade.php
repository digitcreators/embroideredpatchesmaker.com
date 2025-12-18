@extends('include.main')
@section('title' , 'Order Custom Hard Enamel Pins with Your Logo or Design')
@section('description' , 'Create collectible moments with our premium custom hard enamel pins, which are eye-catching, stylish, and of lasting quality. Start your custom design today!
')
@section('meta_keywords'  , 'Custom Hard Enamel Pins')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/hard-enamel-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
     Make Your Brand Pop with Our <span class="c-text">Custom Hard Enamel Pins</span>
    </h1>
    <p class="ml-4 mt-3">
     Express your brand or creativity using our custom hard enamel pins. We assist you in selecting the appropriate size, colors, and finish that perfectly fit your vision, whether you want something bold, sophisticated, or fun. Every pin is crafted with meticulous precision, using long-lasting materials and featuring a glossy, smooth surface.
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
      <a href="{{route('get-quote')}}" class="btn-order">Hire a Hard Enamel Pins Maker!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/hard-enamel-header.webp') }}" 
         alt="Custom Hard Enamel Pins" title="Custom Hard Enamel Pins"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Explore Our Collection of Bold and Beautiful Hard Enamel Lapel Pins</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded " >
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/hard-img1.webp')}}"
          alt="Hard Enamel Pins"
          title="Hard Enamel Pins"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/hard-img2.webp')}}"
          alt="Hard Enamel Pins"
          title="Hard Enamel Pins"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/hard-img3.webp')}}"
          alt="Hard Enamel Pins"
          title="Hard Enamel Pins"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/hard-img4.webp')}}"
          alt="Hard Enamel Pins"
          title="Hard Enamel Pins"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/hard-img5.webp')}}"
          alt="Hard Enamel Pins"
          title="Hard Enamel Pins"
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
        Shine Bright with Our Stylish and Striking Hard Enamel Pins for Sale</h2>
        <p class="text-base text-black">
        Embroidered Patches Maker transforms your innovative ideas into high-quality, hard enamel pins designed to withstand the test of time. We're here to help you create something truly memorable. Hard enamel pins are distinguished by their smooth, polished appearance and their exceptional longevity. Each pin is made of metal and filled with colored enamel that is baked until it becomes hard and glossy. Even when used every day, this procedure guarantees the pins a superior finish and extended life. If you are selling or gifting them, we can also help with packaging ideas.
        </p>
        <p class="text-base text-black my-2">
        Simply share your design idea with our team, and we will assist in selecting the correct size, plating, and backing options. Our team closely collaborates with you at every stage. We guarantee every aspect of your pin appears precisely as you envision it. Do you prefer something striking and bright? No problem at all. We provide total customization so that your pins exactly capture your concept. And if you need assistance with where to start, we're happy to guide you through the process. In addition to that, we also produce <a href="{{route('soft-enamel-pins')}}" class="link-stiling" bis_skin_checked="1">soft enamel pins</a> and <a href="{{route('printed-metal-pins')}}" class="link-stiling" bis_skin_checked="1">printed metal pins</a>. Ready to design your hard enamel pins? Let’s get started!
        </p>
       </div>
            <div class="" bis_skin_checked="1">
                <img src="{{asset('images/hard-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Leading Back Patches" title="Leading Back Patches">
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
                <img src="{{asset('images/hard-patches2.webp')}}" alt="Back Patches Makers" title="Back Patches Makers" class="mx-auto w-[600px] mt-8">
            </div>
    <div bis_skin_checked="1">
        <h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
         Vibrant Hard Enamel Pins with Glitter That Wow at First Glance</h2>
        <p class="text-base text-black">
        Seeking a small item with a great impact? Perfect for sharing your story, promoting your brand, or marking a special occasion, our customized hard enamel pins come in a fashionable, wearable shape. Your ideas come to life at Embroidered Ptches Maker with vibrant color, glossy surfaces, and flawless, smooth finishes. Hard enamel pins are appreciated for their sophisticated appearance and strong quality. Their polished finish gives them a premium look that lasts for years, while resisting chipping and fading.
        </p>
        <p class="text-base text-black my-2">
        We will assist you in creating a pin that actually fits, adding a cool touch to your merchandise. Choose from a variety of customization options, including metal finishes (such as gold, black, silver, or rose gold) and fasteners. You only need to send your rough sketch, logo, or even a concept. Our friendly team will help you with honest suggestions. We are here to work with you and help bring your idea to life, so people genuinely enjoy wearing it. Besides, we have no minimum order limits, so you can contact us for a hard enamel pin bulk order or just a few pieces. Other than that, you can also order <a href="{{route('die-struck-pins')}}" class="link-stiling" bis_skin_checked="1">die-struck pins</a> and <a href="{{route('safety-pins')}}" class="link-stiling" bis_skin_checked="1">safety pins</a> from us.
        </p>
    </div>
        </div>
    </div>
</div>
</section>
	
 @include('include.counter-3')

 @include('include.featured-section')


<section class="py-12 bg-section">
  <div class="mx-auto px-4">
    <div class="flex flex-col items-center text-center text-white">
      <h2 class="text-3xl font-bold ">
       Digitize Your Hard Enamel Pin Custom Design Exactly the Way You Imagine 
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-hard.webp')}}"
          alt="Digitize Your Hard Enamel Pin"
          title="Digitize Your Hard Enamel Pin"
          loading="lazy"
          class="w-full h-auto rounded"
          width="580"
          height="391"
        />
      </div>

      <div class="w-full flex flex-col justify-center space-y-6 text-white p-4 text-sm mt-6">
        <div>
          <span class="text-lg font-semibold block mb-5">1. Bold Colors with a Perfect Finish</span>
          <p class="mt-2">
            We transform your design into stunning hard enamel pins with bright colors, using premium-quality metal and vibrant enamel for a sleek, glossy surface.
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Skilled Craftsmanship for Every Detail</span>
          <p class="mt-2">
            No challenge is too great for our experienced team, including the most complex designs. We meticulously produce your design with precision, ensuring it looks exactly as you envisioned.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Long-Lasting Pins That Stand Out</span>
          <p class="mt-2">
            Our hard enamel pins retain their shape and shine, making them perfect for jackets, bags, and hats. They resist scratches and fading and are built to last. 
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Custom Options for Any Occasion or Brand</span>
          <p class="mt-2">
            We guarantee that the hard enamel pin badge is a suitable fit for your needs. Simply share your design with us, and our team will take care of the rest – from shaping to delivery.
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
          <img src="{{asset('images/hard-testimonial1.webp')}}" loading="lazy" alt="Carlos" title="Carlos">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Carlos</h4>
          <p class="">
            “I had a particular design in mind, and they did a pretty good job—every little detail was spot on, and the colors were vivid. The pins look and feel top-quality. I am going to order again soon.”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/hard-testimonial2.webp')}}" loading="lazy" alt="Sophie" title="Sophie">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Sophie</h4>
          <p class="">
            "Being an artist, I wanted enamel pins that matched my style. The team was very helpful in guiding me through the process of selecting colors and materials. The pins looked fantastic and sold out quickly.”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/hard-testimonial3.webp')}}" loading="lazy" alt="Jordan" title="Jordan">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Jordan</h4>
          <p class="">
            “We ordered bespoke pins for our event, and everybody loved them. The quality was outstanding, but what was most noteworthy was how simple and easy the entire process was. I would highly recommend their services.”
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
      <h2 class="text-3xl font-bold mb-4 text-white">Digitize Your Hard Enamel Pins Now!</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
        With thorough guidance on size, shape, finish, and plating options, we craft your imagination into stunning enamel pieces. Make pins representing your brand that are strong, polished, and durable!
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
        src="{{ asset('images/hard-enamel-cta.webp') }}" 
        alt="Digitize Your Hard Enamel Pins Now!" title="Digitize Your Hard Enamel Pins Now!"
        loading="lazy" 
        width="315px"
        height="315px"
        class="max-w-md object-contain object-right"
      />
    </div>

  </div>
</div>

@endsection