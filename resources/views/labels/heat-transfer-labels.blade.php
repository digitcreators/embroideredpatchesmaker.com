@extends('include.main')
@section('title' , 'Custom Heat Transfer Labels - Soft, Tagless and Durable')
@section('description' , "Get high-quality Custom Heat Transfer Labels for your garments. Perfect for branding, long-lasting, and designed with precision for any clothing line.
")
@section('meta_keywords'  , 'Heat Transfer Labels')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/heat-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Durable <span class="c-text">Custom Heat Transfer Labels</span> in the USA That Stick and Last
    </h1>
    <p class="ml-4 mt-3">
        At Embroidered Patches Maker, we not only provide labels but also work with you as creative partners. We ensure that each label is smooth, soft on the skin, durable, and complements all types of clothing. With a tagless finish, our heat transfer labels provide a clean and professional appearance that your customers will appreciate.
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
      <a href="{{route('get-quote')}}" class="btn-order">Buy Heat Transfer Labels Online USA!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/heat-header.webp') }}" 
         alt="Custom Heat Transfer Labels" title="Custom Heat Transfer Labels"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Check Out Our Collection of Smooth and Stylish Heat Transfer Clothing Labels</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded ">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/heat-img1.webp')}}"
          alt="Heat Transfer Labels"
          title="Heat Transfer Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/heat-img2.webp')}}"
          alt="Heat Transfer Labels"
          title="Heat Transfer Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/heat-img3.webp')}}"
          alt="Heat Transfer Labels"
          title="Heat Transfer Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/heat-img4.webp')}}"
          alt="Heat Transfer Labels"
          title="Heat Transfer Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/heat-img5.webp')}}"
          alt="Heat Transfer Labels"
          title="Heat Transfer Labels"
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
        Brand Smarter with Our Skin-Friendly Printed Heat Transfer Labels</h2>
        <p class="text-base text-black">
        At Embroidered Patches Maker, we create exceptional heat transfer labels that seamlessly blend into the fabric, resulting in a clean and polished appearance. This tagless look is comfortable against the skin. Heat transfer labels for clothing are a great alternative to traditional tags. Using heat and pressure, they are easily printed onto the fabric.
        </p>
        <p class="text-base text-black my-2">
        Moreover, customers love these since they are soft and long-lasting. No more discomfort or itchy labels! We understand that everyone has their vision and requirements. We offer exceptional customization for designs, sizes, and colors. If you would like us to help you add size information, care instructions, logos, or any other details, we will be glad to assist you. In addition to heat transfer labels, we also design and create <a href="{{route('exclusive-hang-tags')}}" class="link-stiling" bis_skin_checked="1">exclusive hang tags</a> and <a href="{{route('tpu-labels')}}" class="link-stiling" bis_skin_checked="1">TPU labels</a>.
        </p>
        <p class="text-base text-black">
        We assure you of a swift and easy process. Our team is always there to support you throughout the process. We use the finest inks and materials that can withstand frequent washings and wear without losing their appearance. Well-known brands, as well as startups, have been ordering from us, and we have consistently delivered high-quality labeling solutions. Your success is our utmost priority, and that is why we are here to support you at every stage. 
        </p>
        </div>
            <div class="" bis_skin_checked="1">
                <img src="{{asset('images/heat-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Printed Heat Transfer Labels" title="Printed Heat Transfer Labels">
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
                <img src="{{asset('images/heat-patches2.webp')}}" alt="Heat Transfer Labels" title="Heat Transfer Labels" class="mx-auto w-[600px] mt-8">
            </div>
    <div bis_skin_checked="1">
        <h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
        Your Go-To Heat Transfer Labels Manufacturer That Gets Your Style</h2>
        <p class="text-base text-black">
        Want to redesign your apparel line? Our heat transfer labels will put that 'designed and tailored' touch to your clothes without compromising on comfort. The heat transfer labels are applied directly to the fabric, providing a clean look while still offering a comfortable feel. Every detail matters, which is why we provide custom-designed labels suited to your brand’s identity and style. We guarantee that your message is clear and readable, whether it's a bright logo or a simple information tag.
        </p>
        <p class="text-base text-black my-2">
        Moreover, we utilize cutting-edge technology and premium-grade materials to ensure your labels remain bright and crisp. You have many options to select from, whether you want a soft, metallic, or glossy finish, and our team is ready to help you bring your ideas to life. We have got you covered with custom solutions, whether you need heat transfer labels for t-shirts, heat transfer labels for swimmer, or heat transfer neck labels.
        </p>
        <p class="text-base text-black">
        Furthermore, we provide quick turnaround and friendly customer service. We are here to help you represent your brand identity in the right way. You can also buy <a href="{{route('woven-labels')}}" class="link-stiling" bis_skin_checked="1">woven labels</a> and <a href="{{route('tyvek-labels')}}" class="link-stiling" bis_skin_checked="1">Tyvek labels</a> from us. So, let’s create something beautiful together that modern customers will love. 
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
      Digitize Your Heat Transfer Label Design Exactly the Way You Imagine 
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-heat-label.webp')}}"
          alt="Digitize Your Heat Transfer Label"
          title="Digitize Your Heat Transfer Label"
          loading="lazy"
          class="w-full h-auto rounded"
          width="580"
          height="391"
        />
      </div>

      <div class="w-full flex flex-col justify-center space-y-6 text-white p-4 text-sm mt-6">
        <div>
          <span class="text-lg font-semibold block mb-5">1. High-Resolution Printing for Clean, Long-lasting Labels </span>
          <p class="mt-2">
            We utilize advanced digitizing tools to convert your design into clean, crisp heat transfer labels. Your label remains fresh and sharp even after repeated wear and washing.
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Skilled Craftsmanship for Precision Details</span>
          <p class="mt-2">
            No challenge is too great for our experienced team, including the most complex designs. We meticulously produce your design with precision, ensuring it looks exactly as you envisioned.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Soft, Smooth Finish for Every Garment Type</span>
          <p class="mt-2">
            We meticulously design your heat transfer label to feel soft against the skin. No cracking, peeling, or discomfort – just smooth, durable labels that look clean and good.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Custom TPU Labels For Every Use</span>
          <p class="mt-2">
            We guarantee that the label is a suitable fit for your product. Simply share your design with us, and our team will take care of the rest – from digitizing to final production.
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
          <img src="{{asset('images/heat-testimonial1.webp')}}" loading="lazy" alt="Claire" title="Claire">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Claire</h4>
          <p class="">
            “These heat transfer labels were perfect for our outerwear line since we wanted a tagless solution. The quality is outstanding, even after many washings. The labels also feel really smooth on the skin. Incredible services!”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/heat-testimonial2.webp')}}" loading="lazy" alt="Jay" title="Jay">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Jay</h4>
          <p class="">
            “Although ordering these labels initially worried me, as I was doing it for the first time, the team made it really simple. I sent a rough sketch over, and they created a lovely heat transfer label that perfectly fit my brand. Will be back without a doubt for my next order.”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/heat-testimonial3.webp')}}" loading="lazy" alt="Amanda" title="Amanda">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Amanda</h4>
          <p class="">
            “For our kids' brand, switching from sew-on tags to heat transfer labels has been a game-changer. The print remains crisp after numerous washes, and the finish is exceptionally soft. We were pretty amazed by the quality and attention to detail. Fantastic results and excellent service!”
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
      <h2 class="text-3xl font-bold mb-4 text-white">Digitize Your Heat Transfer Labels Now!</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
        Contact our team to get started. Feel free to ask questions, discuss your design ideas, and explore customization options. We offer premium labels that are comfortable and suitable for every type of clothing.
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
        src="{{ asset('images/heat-cta.webp') }}" 
        alt="Digitize Your Heat Transfer Labels Now!" title="Digitize Your Heat Transfer Labels Now!Digitize Your Heat Transfer Labels Now!"
        loading="lazy" 
        width="315px"
        height="315px"
        class="max-w-md object-contain object-right"
      />
    </div>

  </div>
</div>




@endsection