@extends('include.main')
@section('title' , 'Best Custom Screen Printed Labels Crafted for Perfection')
@section('description' , 'Get custom screen-printed labels from Embroidered Patches Maker and receive the best products. Our team is dedicated to delivering premium solutions.
')
@section('meta_keywords'  , 'Custom Screen Printed Labels')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/screen-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Improve Your Brand Identity with Our Premium <span class="c-text">Custom Screen-Printed Labels</span>
    </h1>
    <p class="ml-4 mt-3">
        Embroidered Patches Maker is a leading supplier of personalized screen-printed labels. Our labels are perfect in every way, offering precision along with durability. We have been in the industry for over a decade, consistently delivering excellence to our valued clients. We deliver quality solutions that never fail to attract attention.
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
      <a href="{{route('get-quote')}}" class="btn-order">Get Our Labels Now!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/screen-header.webp') }}" 
         alt="Custom Screen-Printed Labels" title="Custom Screen-Printed Labels"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Premium Quality Screen-Printed Labels We Made</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded ">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/screen-img1.webp')}}"
          alt="Screen Printed Labels"
          title="Screen Printed Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/screen-img2.webp')}}"
          alt="Screen Printed Labels"
          title="Screen Printed Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/screen-img3.webp')}}"
          alt="Screen Printed Labels"
          title="Screen Printed Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/screen-img4.webp')}}"
          alt="Screen Printed Labels"
          title="Screen Printed Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/screen-img5.webp')}}"
          alt="Screen Printed Labels"
          title="Screen Printed Labels"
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
        Give Your Apparel a Premium Finish with Our Screen-Printed Labels for Clothing</h2>
        <p class="text-base text-black">
        Screen printed labels are preferred for accurate translation of designs into fabric. This technique is especially beneficial for brands that require an exact representation of their designs without distortions that thread can sometimes cause. Embroidered Patches Makers offers the screen-printed labels with high precision. Our labels have proven to be effective for designs that include very small text and even intricate artwork. You can check out our previous work to have an idea of the precision we maintain in our work. We have a team of experts who understand the importance of screen printed labels and strive to provide solutions that always exceed expectations. 
        </p>
        <p class="text-base text-black my-2">
        Screen printed labels tend to be lighter than <a href="{{route('woven-labels')}}" class="link-stiling" bis_skin_checked="1">woven labels</a> and <a href="{{route('cotton-labels')}}" class="link-stiling" bis_skin_checked="1">cotton labels</a>, as they use only one thread color in the background material. We pay special attention to matching the colors with the Pantone Matching System (PMS). We will match the color from your artwork to the closest Pantone equivalent. You can also specify the colors of your choice, and we will use those just as you want. We use quality inks that are fade-resistant and last as long as the label does. Reach out to us to receive sharp designs with clean edges and exact proportions with pinpoint accuracy.
        </p>
       </div>
            <div class="" bis_skin_checked="1">
                <img src="{{asset('images/screen-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Screen-Printed Labels for Clothing" title="Screen-Printed Labels for Clothing">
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
                <img src="{{asset('images/screen-patches2.webp')}}" alt="Custom Screen Printed Labels" title="Custom Screen Printed Labels" class="mx-auto w-[600px] mt-8">
            </div>
    <div bis_skin_checked="1">
        <h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
        Get Custom Screen Printed Labels for Apparel With Fast Turnaround</h2>
        <p class="text-base text-black">
        We specialize in delivering screen printed labels with flexibility to meet various timelines. We cater to urgent requests, offering the fastest turnaround. Our standard production turnaround time is competitive, and we can accommodate urgent requests upon request. We never let quality get compromised in the way of providing prompt solutions. Quality is the hallmark of our services, and we ensure it for every order. You can expect superior craftsmanship with meticulous attention to detail, even for orders with tighter schedules. 
        </p>
        <p class="text-base text-black my-2">
        With the rush production option, we ensure our clients don't have to wait for an uncertain number of days. Our quick delivery is not limited to bulk orders, as we also handle small quantity orders, ensuring fast delivery. This makes us stand out in the market, as service providers typically prefer bulk orders and charge substantial fees for small orders. We don't do that as our pricing is reasonable for every order, regardless of the size. We cater to your time-sensitive requirements by directing your order to a specialty production facility as quickly as possible. We don't charge any extra rush fees and deliver the work on time. We also have fast turnaround for <a href="{{route('printed-satin-labels')}}" class="link-stiling" bis_skin_checked="1">printed satin labels</a> and <a href="{{route('woven-cotton-labels')}}" class="link-stiling" bis_skin_checked="1">woven cotton labels</a>.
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
       Digitize Your Screen Satin Labels Exactly the Way You Imagine
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-screen.webp')}}"
          alt="Digitize Your Screen Satin Labels"
          title="Digitize Your Screen Satin Labels"
          loading="lazy"
          class="w-full h-auto rounded"
          width="580"
          height="391"
        />
      </div>

      <div class="w-full flex flex-col justify-center space-y-6 text-white p-4 text-sm mt-6">
        <div>
          <span class="text-lg font-semibold block mb-5">1. Crisp Prints That Capture Every Detail</span>
          <p class="mt-2">
            Custom screen-printed labels offer clean edges that make every detail stand out. We pay special attention to catering to that, and every label we make comes clean and remains bold.
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Lightweight Labels Without Sacrificing Durability</span>
          <p class="mt-2">
            Custom patches are ideal when you want something light. They are light but still tough enough to withstand washing. We ensure each label is crafted for comfort without sacrificing durability.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Perfect Color Matching for Brand Consistency</span>
          <p class="mt-2">
            Your brand colors matter, and we believe they should be transferred with high precision to accurately reflect your identity. With a range of color options, our labels maintain color accuracy. 
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Ideal for Small Text & Logo Precision</span>
          <p class="mt-2">
            Screen printing is the ideal option if your design includes small text. It is also ideal for complex graphics that get printed with every intricate detail. We ensure each design pops clearly without any distortion.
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
          <img src="{{asset('images/lp-testimonial1.webp')}}" loading="lazy" alt="Dean Walker" title="Dean Walker">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Dean Walker</h4>
          <p class="">
            “I am incredibly happy with my order of screen printed labels with logo. It was super easy to place the order, and the price quote I received was reasonable considering I just needed a few labels. They immediately sent me a digital draft for approval, and within 1 day, delivered the labels. So happy with the quality of labels. ”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/lp-testimonial2.webp')}}" loading="lazy" alt="Ramsey Knox" title="Ramsey Knox">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Ramsey Knox</h4>
          <p class="">
            “I ordered screen printed care labels with small text. They provided perfect screen printed labels with text that is easy to read even at a glance. I received exactly what I was hoping for and will definitely reach out to them for future projects. ”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/lp-testimonial3.webp')}}" loading="lazy" alt="Jesse Dawson" title="Jesse Dawson">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Jesse Dawson</h4>
          <p class="">
            “This is my fourth batch from this screen printed labels USA supplier. I have got screen printed fabric tags previously and was very impressed with the quality, price, and everything. This time, I placed an order of screen printed labels for t-shirts, and they came out exceptionally. These are absolutely wonderful as the logo is vivid with accurate colors. ”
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
        Get the best solutions for your screen-printed label needs from our experts, who are dedicated to providing the best products. Reach out for prompt assistance now!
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
        src="{{ asset('images/screen-cta.webp') }}" 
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