@extends('include.main')
@section('title' , 'Durable Custom Die Struck Pins for Timeless Quality & Design')
@section('description' , 'Choose Embroidered Patches Maker for custom die-struck pins. Our experts craft classic designs with precision and a flawless, professional finish every time.
')
@section('meta_keywords'  , 'Custom Die Struck Pins')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/die-struck-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
     Premium <span class="c-text">Custom Die-Struck</span> Pins from Industry Experts
    </h1>
    <p class="ml-4 mt-3">
     When it comes to creating a custom die-struck pin, it is essential to choose a reliable service provider who can turn your unique vision into reality. The only limit in design is your imagination, and with expert support from Embriodered Patches Maker, you can bring the most intricate ideas to life. 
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
    <img src="{{ asset('images/die-struck-header.webp') }}" 
         alt="Custom Die-Struck Pins" title="Custom Die-Struck Pins"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">High Quality Die Struck Pins We Made</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded ">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/die-img1.webp')}}"
          alt="Die Struck Pin"
          title="Die Struck Pin"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/die-img2.webp')}}"
          alt="Die Struck Pin"
          title="Die Struck Pin"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/die-img3.webp')}}"
          alt="Die Struck Pin"
          title="Die Struck Pin"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/die-img4.webp')}}"
          alt="Die Struck Pin"
          title="Die Struck Pin"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/die-img5.webp')}}"
          alt="Die Struck Pin"
          title="Die Struck Pin"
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
        High-Quality Die Struck Lapel Pins with Impressive Detailing</h2>
        <p class="text-base text-black">
        Custom die struck pins have metal designs that stand out beautifully. Our exceptional team creates new dies for every project. These are used to press custom artwork into metals, resulting in a unique design. Our team is dedicated to providing unique solutions that are truly one of a kind. Each of the die struck pins we prepare exceeds the client's expectations.  We cater to every color and design need. Customers who are looking for designs with intricate detailing will be happy with our die struck pins. Those who want to mix and match colors in their design will be satisfied with our pins, which are crafted with high accuracy. 
        </p>
        <p class="text-base text-black my-2">
        Die struck pins can be used as gifts suitable for all occasions. Our creative team has experience in handcrafting unique artwork from scratch. They can create team logos and emblems with perfect accuracy. In addition to these, they also possess expertise to provide the finest quality <a href="{{route('printed-metal-pins')}}" class="link-stiling" bis_skin_checked="1">printed metal pins</a> and <a href="{{route('safety-pins')}}" class="link-stiling" bis_skin_checked="1">safety pins</a>. We are the right place for all your design needs. Embroidered Patches Maker has served in the industry for over a decade, and when it comes to die struck pins, we take pride in providing outstanding quality pins that reflect your personality. 
        </p>
       </div>
            <div class="" bis_skin_checked="1">
                <img src="{{asset('images/die-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Leading Back Patches" title="Leading Back Patches">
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
                <img src="{{asset('images/die-patches2.webp')}}" alt="Back Patches Makers" title="Back Patches Makers" class="mx-auto w-[600px] mt-8">
            </div>
    <div bis_skin_checked="1">
        <h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
        Bring Your Ideas to Life with Long-Lasting Custom Die-Struck Pins</h2>
        <p class="text-base text-black">
        To get started on personalized die-struck pins, all we need are a few ideas. Just fill out one of our free quote forms, and our team will begin the process, not only focusing on the visual appeal but also prioritizing durability at every step. Our process begins with creating a unique design with your help. You can send us your ideas, and we will provide you with the free artwork. We also provide you with the benefit of revisions, so you can request as many as you want until you are satisfied with the design. Once the design is finalized, it is machined into a custom die. It is then used to press the artwork onto metal sheets of your choice. You can choose material from iron, brass, and copper.
        </p>
        <p class="text-base text-black my-2">
        The dies created by our team press the detailed images into metal sheets, resulting in beautiful impressions. We prefer this method because the pressure used to press a design into a pin results in a denser piece of metal, resulting in durable designs that last a lifetime. Once the pins are struck, the design moves to the metal plating process to get a splash of color. We also provide <a href="{{route('soft-enamel-pins')}}" class="link-stiling" bis_skin_checked="1">soft enamel pins</a> and <a href="{{route('hard-enamel-pins')}}" class="link-stiling" bis_skin_checked="1">hard enamel pins</a> that are built to last.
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
       Digitize Your Die Struck Pins Custom Design Exactly the Way You Imagine 
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-die.webp')}}"
          alt="Digitize Your Die Struck Pins"
          title="Digitize Your Die Struck Pins"
          loading="lazy"
          class="w-full h-auto rounded"
          width="580"
          height="391"
        />
      </div>

      <div class="w-full flex flex-col justify-center space-y-6 text-white p-4 text-sm mt-6">
        <div>
          <span class="text-lg font-semibold block mb-5">1. Crafted to Perfection with Premium Metalwork</span>
          <p class="mt-2">
            Our die struck pins are crafted using high-quality metals, ensuring a clear and durable finish. These pieces are precisely crafted so that they deliver timeless appeal, ideal for any purpose.
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Detailed Artwork Replicated With Ease</span>
          <p class="mt-2">
            Die struck pins offer raised areas that create intricate depth, giving a sense of design. This timeless technique brings your logo or message to life with precise detailing that we handle with ease. 
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Classic Finish Options to Match Your Style</span>
          <p class="mt-2">
            Give your pins the exact look you envision. You can choose from antique gold, silver, bronze, nickel, and many more finishes to add character to your die struck pins and custom designs.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Perfect for Recognition & Award Programs</span>
          <p class="mt-2">
            Custom die pins provide a great way to celebrate achievements and are widely used for honoring employees and recognizing service. They are ideal for any event where lasting impressions matter most. 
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
          <img src="{{asset('images/die-testimonial1.webp')}}" loading="lazy" alt="Michele Foster" title="Michele Foster">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Michele Foster</h4>
          <p class="">
            “Embriodered Patches Maker is the top die struck pins manufacturer in the USA. The team is amazing in their job and always up to provide the best services. The best part about them is that they work on die struck pins no minimum policy, which was a huge relief for me as I just needed 10 polish die struck pins for an event. ”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/die-testimonial2.webp')}}" loading="lazy" alt="Judy Smith" title="Judy Smith">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Judy Smith</h4>
          <p class="">
            "I placed my order in urgency and was initially worried if they would be able to deliver the die struck pins bulk order on time. It was a huge relief when I received the order right on time. The team accepted my order, offering a wholesale price without charging extra for the rush. I was constantly kept updated on the progress and received great work. ”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/die-testimonial3.webp')}}" loading="lazy" alt="Ryan Slemp" title="Ryan Slemp">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Ryan Slemp</h4>
          <p class="">
            “I am very impressed with the precise detailing in the die struck pins I ordered. They helped me with finalizing the design and were quick to understand what I was looking for. Truly amazing customer service, and the pins are absolutely wonderful. Definitely going to get their services for my other projects.”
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
        The possibilities are endless for custom die struck pins, and our team is here to help you with the best solutions. Give us a call today and see what makes us the best custom pin makers in the industry.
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
        src="{{ asset('images/die-struck-cta.webp') }}" 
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