@extends('include.main')
@section('title' , 'Custom Cotton Labels for Timeless Style and Comfort')
@section('description' , 'Give your creations a unique touch with our stylish and durable custom cotton labels. We use premium quality materials for durability and eco-friendliness.
')
@section('meta_keywords'  , 'Custom Cotton Labels')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/cotton-label-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Soft, Stylish & Sustainable <span class="c-text">Custom Cotton Labels</span> for Your Brand
    </h1>
    <p class="ml-4 mt-3">
      Give your products an elegant touch with our beautiful custom cotton labels. At Embroidered Patches Maker, our labels are long-lasting for daily wear and are designed for different purposes. Each label is aligned with your brand’s tone and adds a personal touch that sets your creation apart. 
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
      <a href="{{route('get-quote')}}" class="btn-order">Buy Cotton Labels for Clothing!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/cotton-label-header.webp') }}" 
         alt="Custom Cotton Labels for Your Brand" title="Custom Cotton Labels for Your Brand"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Have a Peek at Our Labels Made with Heart and Cotton</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded " title="Get free quote for bullion patches">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/cotton-img1.webp')}}"
          alt="Cotton Labels"
          title="Cotton Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/cotton-img2.webp')}}"
          alt="Cotton Labels"
          title="Cotton Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/cotton-img3.webp')}}"
          alt="Cotton Labels"
          title="Cotton Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/cotton-img4.webp')}}"
          alt="Cotton Labels"
          title="Cotton Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/cotton-img5.webp')}}"
          alt="Cotton Labels"
          title="Cotton Labels"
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
        Bring Comfort and Class to Your Clothing with Custom Cotton Labels</h2>
        <p class="text-base text-black">
        Cotton labels are loved for their softness, strength and their amazing feel. With our digitizing know-how, you can now make them seem just as great as they feel. Our cotton label digitizing service transforms your original ideas into premium, embroidery-ready files that accurately reflect the personality of your company. 
        </p>
        <p class="text-base text-black my-2">
        To create clear, accurate stitch patterns for your work, our team employs modern digitizing technologies that ensure color accuracy and clarity. Every aspect, from fonts, textures and borders, is precisely tailored for cotton's particular surface. Our team will collaborate with you to discuss the thread colors and stitching style that would suit your brand’s image. You get a professional-looking label with an elegant feel which remains durable even after being washed several times. 
        </p>
        <p class="text-base text-black">
        Furthermore, our professionals are here to help you if you're unsure of the ideal size or position for your product. We will assist you in selecting the appropriate thread type and stitch direction to guarantee your cotton labels sew flawlessly on any clothing. We deliver consistent, premium quality on every order, whether it's one piece or a bulk order. You can also order <a href="{{route('woven-labels')}}" class="link-stiling" bis_skin_checked="1">woven labels</a> or <a href="{{route('tpu-labels')}}" class="link-stiling" bis_skin_checked="1">TPU labels</a> from us to make your brand stand out with class and attention to detail. 
        </p>
       </div>
            <div class="" bis_skin_checked="1">
                <img src="{{asset('images/cotton-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Custom Cotton Labels" title="Custom Cotton Labels">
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
                <img src="{{asset('images/cotton-patches2.webp')}}" alt="Custom Cotton Labels" title="Custom Cotton Labels" class="mx-auto w-[600px] mt-8">
            </div>
    <div bis_skin_checked="1">
        <h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
        Let Your Brand Express Itself Through Our Custom Cotton Labels Manufacturer </h2>
        <p class="text-base text-black">
        Your cotton label is the voice of your brand sewn onto every item. A perfectly printed cotton label adds a personal touch to your items and reflects the heart of your work. We help you create labels that look sophisticated, feel smooth, and last a long time, even after many washes.
        </p>
        <p class="text-base text-black my-2">
        Our team provides high-quality cotton label printing so that it maintains its charm and appeal for a long time. We bring your ideas to life with brilliant colors, crisp text, and sleek finishes thanks to cutting-edge printing techniques. Every label we produce is clear, clean, and aligned with your vision. We customize every element to fit your brand's tone and audience, whether you need cotton clothing tags with logo or soft cotton name labels.
        </p>
        <p class="text-base text-black">
        We also make sure the whole procedure is effortless. Our professionals will help you with expert recommendations to ensure your labels seem perfect as you pick the texture, thread color, and design layout. We prioritise both aesthetic appeal and practicality to ensure your cotton labels are comfy to wear and look good. You can order a variety of services from us, such as <a href="{{route('printed-satin-labels')}}" class="link-stiling" bis_skin_checked="1">printed satin labels</a> and <a href="{{route('heat-transfer-labels')}}" class="link-stiling" bis_skin_checked="1">heat transfer labels</a>, if you want to grow your brand and leave a lasting impression 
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
       Digitize Your Cotton Label Design Exactly the Way You Imagine 
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-cotton.webp')}}"
          alt="Digitize Your Cotton Label"
          title="Digitize Your Cotton Label"
          loading="lazy"
          class="w-full h-auto rounded"
          width="580"
          height="391"
        />
      </div>

      <div class="w-full flex flex-col justify-center space-y-6 text-white p-4 text-sm mt-6">
        <div>
          <span class="text-lg font-semibold block mb-5">1. High-Quality Digitizing for Soft Cotton Labels </span>
          <p class="mt-2">
            We use advanced digitizing tools to convert your design into clean embroidery-ready files. Your cotton label remains fresh, sharp, and vibrant even after regular washing.
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Skilled Craftsmanship for Perfect Label Detail</span>
          <p class="mt-2">
            No challenge is too great for our experienced team, including the most complex designs. We meticulously produce your design with precision, ensuring it looks exactly as you envisioned.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. PSeamless Stitch Flow for Small and Delicate Labels</span>
          <p class="mt-2">
            We meticulously digitize your cotton label with accuracy and care, resulting in smooth stitch paths, balanced textures, and no rough edges that look sharp and professional.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Custom Embroidery Files For Every Cotton Type</span>
          <p class="mt-2">
            We guarantee that the digitized file suits your fabric, whether it is organic, brushed or heavy cotton. Simply share your design with us, and our team will handle the rest. 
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
          <img src="{{asset('images/cotton-testimonial1.webp')}}" loading="lazy" alt="Carter" title="Carter">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Carter</h4>
          <p class="">
            "I'm very happy with the cotton fabric labels I ordered for my handmade clothes. The print quality is excellent, and the material feels soft and long-lasting. It gives my brand a premium feel.”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/cotton-testimonial2.webp')}}" loading="lazy" alt="Selena" title="Selena">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Selena</h4>
          <p class="">
            "These cotton labels are precisely what I was searching for. The team took care of every aspect, from the texture, font, to the colors. Finally, my brand looks professional, the way I wanted it to look.”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/cotton-testimonial3.webp')}}" loading="lazy" alt="Mitchell" title="Mitchell">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Mitchell</h4>
          <p class="">
            "I ordered cotton labels from their site, and they have literally elevated the appearance of my products. Customers love the aesthetic appeal and the finishing touch. Plus, both the service quality and customer care were excellent.”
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
      <h2 class="text-3xl font-bold mb-4 text-white">Wrap Your Creations In Style with Personalized Cotton Fabric Labels</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
      Give your labels a clean look and long-lasting finish. If you have any questions or want to explore customization options, you can talk to our team. We will ensure your label perfectly represents your brand!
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
        src="{{ asset('images/cotton-label-cta.webp') }}" 
        alt="Wrap Your Creations In Style with Personalized Cotton Fabric Labels" title="Wrap Your Creations In Style with Personalized Cotton Fabric Labels" 
        loading="lazy" 
        width="315px"
        height="315px"
        class="max-w-md object-contain object-right"
      />
    </div>

  </div>
</div>

@endsection