@extends('include.main')
@section('title' , 'Luxury Exclusive Hang Tags | Improve Your Brand Appeal ')
@section('description' , 'Let your product shine with exclusive hang tags that offer luxury appeal and quality presentation. We help you create a great experience for your customers.
')
@section('meta_keywords'  , 'Exclusive Hang Tags')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/exclusive-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
     Give Your Brand the Signature It Deserves with Our <span class="c-text">Best Exclusive Hang Tags</span> 
    </h1>
    <p class="ml-4 mt-3">
     Make your product stand out with perfectly crafted, exclusive hang tags that represent your brand's identity. We make sure your hang tag clearly conveys quality at first sight. Together, let's produce something great that helps you connect with your customer the moment they touch the tag. 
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
      <a href="{{route('get-quote')}}" class="btn-order">Buy Custom Exclusive Hang Tags!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/exclusive-header.webp') }}" 
         alt="Best Exclusive Hang Tags" title="Best Exclusive Hang Tags"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Explore Our Collection of High-End Exclusive Hang Tags for Clothing </h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/exclusive-img1.webp')}}"
          alt="Exclusive Hang Tag patches"
          title="Exclusive Hang Tag patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/exclusive-img2.webp')}}"
          alt="Exclusive Hang Tag patches"
          title="Exclusive Hang Tag patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/exclusive-img3.webp')}}"
          alt="Exclusive Hang Tag patches"
          title="Exclusive Hang Tag patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/exclusive-img4.webp')}}"
          alt="Exclusive Hang Tag patches"
          title="Exclusive Hang Tag patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/exclusive-img5.webp')}}"
          alt="Exclusive Hang Tag patches"
          title="Exclusive Hang Tag patches"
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
        Add a Touch of Class with Our Luxury Exclusive Hang Tags </h2>
        <p class="text-base text-black">
        At Embroidered Patches Maker, our unique hang tags are designed to attract attention. These are not just basic tags but are carefully crafted to improve your packaging and create a memorable impression on the customers. Our exclusive hang tags capture attention at first glance, whether you're introducing a fashion line, premium cosmetics, or handcrafted accessories. Made from premium cardstock with crisp finishes and rich textures, every tag is designed to match the quality of your product.
        </p>
        <p class="text-base text-black my-2">
        To complement your brand's character, we assist you in selecting the appropriate size, style, and finish—matte, glossy, embossed, or foil-stamped. Let us know if you want to add QR codes for digital touchpoints, and if you need space for handwritten notes. You decide everything.
        </p>
        <p class="text-base text-black">
        We help you along the process. From helping you with ideas to ensuring the finished tags meet your standards, we're here to work with you. So, if you want your customers to notice, pay attention to, and recall your brand, go for a tag that feels unique. Reach out today and let us design awesome hang tags that reflect your products as well as your attention to detail. Besides, you can also get <a href="{{route('raised-silicone-labels')}}" class="link-stiling" bis_skin_checked="1">raised silicone labels</a> and <a href="{{route('heat-transfer-labels')}}" class="link-stiling" bis_skin_checked="1">heat transfer labels</a> from us.
        </p>
       </div>
            <div class="" bis_skin_checked="1">
                <img src="{{asset('images/exclusive-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Luxury Exclusive Hang Tags" title="Luxury Exclusive Hang Tags">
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
                <img src="{{asset('images/exclusive-patches2.webp')}}" alt="Exclusive Hang Tags" title="Exclusive Hang Tags" class="mx-auto w-[600px] mt-8">
            </div>
    <div bis_skin_checked="1">
        <h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
         Unique Exclusive Hang Tags for Products That Set Them Apart</h2>
        <p class="text-base text-black">
        In our opinion, a well-designed hang tag effectively conveys your brand's story. It can evoke emotions and stimulate curiosity. Our exclusive hang tags with logo are designed to grab attention and be remembered. Select from bespoke hole positions, layered designs, or multi-tag collections that open like little booklets. You can add small details, such as a signature string, gold grommet, or even natural twine.
        </p>
        <p class="text-base text-black my-2">
        Moreover, we also provide several customization options, allowing you to add your brand's origin, sustainability promise, or care instructions in a personal and considerate form. Using premium materials and an elegant design turns your tag into the product's attraction rather than just an add-on. You can also get blank hang tags if you're into DIY and want to decorate them your way.
        </p>
        <p class="text-base text-black">
        From high-end fashion companies to artisans, our unique hang tags are suited to your style. We will work closely to realize your concept and produce something lovely that will appeal to your customers. We treat every order with care and creativity, whether you need <a href="{{route('stock-woven-labels')}}" class="link-stiling" bis_skin_checked="1">stock woven labels</a>, <a href="{{route('dye-sublimation-labels')}}" class="link-stiling" bis_skin_checked="1">dye sublimation labels</a>, or any other type. Before it is even touched, let your hang tag be the subtle feature that speaks everything about your item.
        </p>
    </div>
        </div>
    </div>
</div>
</section>
	
 @include('include.counter-4')

 @include('include.featured-section')


<section class="py-12 bg-section">
  <div class="mx-auto px-4">
    <div class="flex flex-col items-center text-center text-white">
      <h2 class="text-3xl font-bold ">
       Digitize Your Exclusive Hang Tag Design Exactly the Way You Imagine 
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-exclusive.webp')}}"
          alt="Digitize Your Exclusive Hang Tag"
          title="Digitize Your Exclusive Hang Tag"
          loading="lazy"
          class="w-full h-auto rounded"
          width="580"
          height="391"
        />
      </div>

      <div class="w-full flex flex-col justify-center space-y-6 text-white p-4 text-sm mt-6">
        <div>
          <span class="text-lg font-semibold block mb-5">1. Crisp Printing on Premium Cardstock</span>
          <p class="mt-2">
            We turn your design into high-quality exclusive hang tags with sharp text, vibrant colors, and clean finishes that feel as good as they look.
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Skilled Craftsmanship for a Polished Look</span>
          <p class="mt-2">
            No challenge is too great for our experienced team, including the most complex designs. We meticulously produce your design with precision, ensuring it looks exactly as you envisioned.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Strong, Stylish and Made to Last</span>
          <p class="mt-2">
            We meticulously design your hang tags to feel smooth, maintain their shape, and be strong—no flimsy paper or fading, just beautiful tags that represent your brand.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Custom Tags for Every Product and Purpose</span>
          <p class="mt-2">
            We guarantee that the tag is a suitable fit for your product. Simply share your design with us, and our team will take care of the rest – from layout to delivery.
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
          <img src="{{asset('images/exclusive-testimonial1.webp')}}" loading="lazy" alt="Mason" title="Mason">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Mason</h4>
          <p class="">
            “I run a handcrafted jewelry business and wanted something that looked elegant. The unique hang tags provided just what was lacking—rich paper quality and a high-end finish. Highly recommended!”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/exclusive-testimonial2.webp')}}" loading="lazy" alt="Isla" title="Isla">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Isla</h4>
          <p class="">
            “I had a design idea in mind—matte black cardstock with gold foil—and they captured my vision perfectly. The entire process felt cooperative and smooth. These tags improved my product presentation right away!"
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/exclusive-testimonial3.webp')}}" loading="lazy" alt="Sofia" title="Sofia">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Sofia</h4>
          <p class="">
            “The embossed texture and the vivid colors felt next-level. People were curious about where we got them! I never imagined a hang tag could make such a big impact, but it actually enhanced the entire experience.”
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
      <h2 class="text-3xl font-bold mb-4 text-white">Digitize Your Exclusive Hang Tags Now!</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
        From elegant to bold, rustic, or minimalist, our team collaborates with you to select the best materials, colors, and finishes to fit the tone of your product. 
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
        src="{{ asset('images/exclusive-cta.webp') }}" 
        alt="Digitize Your Exclusive Hang Tags Now!" title="Digitize Your Exclusive Hang Tags Now!" 
        loading="lazy" 
        width="315px"
        height="315px"
        class="max-w-md object-contain object-right"
      />
    </div>

  </div>
</div>




@endsection