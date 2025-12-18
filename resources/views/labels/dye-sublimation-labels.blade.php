@extends('include.main')
@section('title' , 'Photo-Quality Dye Sublimation Labels for Custom Apparel')
@section('description' , "Rely on our extensive experience in providing premium dye sublimation labels. We offer best solutions catering to any label's needs, regardless of order size.
")
@section('meta_keywords'  , 'Dye Sublimation Labels')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/dye-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Bring Your Designs to Life with Our <span class="c-text">Dye Sublimation Labels</span>
    </h1>
    <p class="ml-4 mt-3">
        Embroidered Patches Maker has immense expertise in custom dye sublimation label production. With over 12 years of experience in the industry, we put our dye sublimation printing capabilities to work for our customers every day. Our modern equipment allows us to produce the best labels that are ideal for any purpose you choose. 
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
    <img src="{{ asset('images/dye-header.webp') }}" 
         alt="Dye Sublimation Labels" title="Dye Sublimation Labels"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Premium Quality Dye Sublimation Labels We Made</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded ">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/dye-img1.webp')}}"
          alt="Dye Sublimation Patches"
          title="Dye Sublimation Patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/dye-img2.webp')}}"
          alt="Dye Sublimation Patches"
          title="Dye Sublimation Patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/dye-img3.webp')}}"
          alt="Dye Sublimation Patches"
          title="Dye Sublimation Patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/dye-img4.webp')}}"
          alt="Dye Sublimation Patches"
          title="Dye Sublimation Patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/dye-img5.webp')}}"
          alt="Dye Sublimation Patches"
          title="Dye Sublimation Patches"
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
        Rely On Us To Get Quality Dye Sublimation Printed Labels</h2>
        <p class="text-base text-black">
        Dye sublimation clothing labels are crafted from quality polyester as the base. They allow for breathtaking designs that can't be achieved using thread, as in <a href="{{route('woven-labels')}}" class="link-stiling" bis_skin_checked="1">woven labels</a> and <a href="{{route('cotton-labels')}}" class="link-stiling" bis_skin_checked="1">cotton labels</a>. Unlike traditional woven labels, the dye sublimation process produces vibrant colors and a soft, flexible feel. At Embroidered Patches Maker, we provide quality dye-sublimation labels. Our process allows us to print directly onto fabric, and we offer flexibility with all orders, regardless of shape and size. The process results in prints that are extremely durable. Since the ink is chemically bonded to the fabric, it can be washed to refresh its vibrant colors.
        </p>
        <p class="text-base text-black my-2">
        Our labels always look superior with photographic details. We have a wide variety of color blends that get your design translated well on fabric with high accuracy. These colors are not only printed on the surface of the label but are absorbed into the material itself. This results in a color-fast clothing label that won't bleed in the wash. Each design is printed in perfect proportions so you can expect to get your design to life with precision. Our dye sublimation process allows for intricate details, making the labels ideal for branding purposes and personal use.
        </p>
        </div>
            <div class="" bis_skin_checked="1">
                <img src="{{asset('images/dye-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Dye Sublimation Printed Labels" title="Dye Sublimation Printed Labels">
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
                <img src="{{asset('images/dye-patches2.webp')}}" alt="Dye Sublimation Clothing Labels" title="Dye Sublimation Clothing Labels" class="mx-auto w-[600px] mt-8">
            </div>
    <div bis_skin_checked="1">
        <h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
        Best Dye Sublimation Clothing Labels with Fast Approval Process</h2>
        <p class="text-base text-black">
        We have an easy process to handle your dye sublimation label requests. We don't make you go through a tiring process to reach out to us. We are easily available, and you are a few clicks away from handing the work to the most competitive hands. You can upload your design or logo with ease. If you haven't decided on the design yet, not to worry, as we have designers who are eager to help you out. Just specify your requirements, and we will help you finalize a dye sublimated label design. Once it is finalized, our team will send you a digital proof instantly. You may request edits if you are not fully satisfied, and our experts will make changes by adhering to your instructions. 
        </p>
        <p class="text-base text-black my-2">
        Once approved, the artwork is sublimated directly onto the polyester base material, resulting in an accurate translation of your design. The design is now locked into the fabric and won't fade over time. This aspect and other quality aspects are ensured by our quality control team. They ensure that each item that leaves our studio is specifically crafted as per the client's instructions and meets the quality standards. You can expect to receive the work on time, regardless of the size of the order, and it is the same for our <a href="{{route('screen-printed-labels')}}" class="link-stiling" bis_skin_checked="1">screen-printed labels</a> and <a href="{{route('tpu-labels')}}" class="link-stiling" bis_skin_checked="1">TPU labels</a>. 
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
       Digitize Your Dye Sublimation Label Design Exactly the Way You Imagine 
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-dye.webp')}}"
          alt="PVC Patches Design"
          title="PVC Patches Design"
          loading="lazy"
          class="w-full h-auto rounded"
          width="580"
          height="391"
        />
      </div>

      <div class="w-full flex flex-col justify-center space-y-6 text-white p-4 text-sm mt-6">
        <div>
          <span class="text-lg font-semibold block mb-5">1. Crisp and Vibrant Colors That Last</span>
          <p class="mt-2">
            Dye sublimation can result in brilliant colors and designs if handled with precision. We handle the process with precision to provide vibrant results with a quality finish.
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Perfect for Complex and Detailed Designs</span>
          <p class="mt-2">
            Dye sublimation is a preferred choice for intricate artwork. With great expertise, we ensure each element of design is precisely transferred to fabric with no misalignments.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Soft and Seamless Fabric Feel</span>
          <p class="mt-2">
            Unlike stiff printed labels, dye sublimation labels maintain the natural softness of the fabric. We ensure the label remains smooth, prioritizing durability throughout the process. 
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Wash-Resistant and Durable Quality</span>
          <p class="mt-2">
            Our dye sublimation labels withstand the test of time. The prints won't fade even from repeated washing as the ink is absorbed into the fibers of the fabric.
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
          <img src="{{asset('images/dye-testimonial1.webp')}}" loading="lazy" alt="Sheila Munoz" title="Sheila Munoz">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Sheila Munoz</h4>
          <p class="">
            "Embroidered Patches Maker is the best option you could ever find for dye-sublimation fabric labels. The team assisted me with the design and everything else. They were very clear about expectations and made the process extremely easy. I was initially hesitant to place such a large order, but I found them to be reliable once I received my order. They are phenomenal and will look forward to getting their services for future projects.”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/dye-testimonial2.webp')}}" loading="lazy" alt="Alex Coltrin" title="Alex Coltrin">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Alex Coltrin</h4>
          <p class="">
            "The team has the best wholesale dye sublimation labels USA. They have been my go-to option for dye sublimation labels for 2 years, and I am consistently noticing improvements in their services. They have been exceptional, and they deserve the fast growth they have achieved in those years. I recommend them to anyone looking for the best dye-sublimation labels made in the USA”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/dye-testimonial3.webp')}}" loading="lazy" alt="Michael Wallace" title="Michael Wallace">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Michael Wallace</h4>
          <p class="">
            “The quality and professionalism are unmatched. I really appreciate the accuracy they maintained while working on my order of dye-sublimation labels with logo. The design was pretty complicated and detailed, and I was worried it would lose the details in print. It didn't! The details are intact, and the colors are exact as in the design. Thank you for being exceptional at the work you do.”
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
        Reach out to us to get the best dye sublimation labels from our experts. Trust our expertise and expect to receive quality labels with prompt delivery.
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
        src="{{ asset('images/dye-cta.webp') }}" 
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