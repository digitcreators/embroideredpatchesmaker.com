@extends('include.main')
@section('title' , 'Custom Motorcycle Patches - Quality Embroidered Biker Patches')
@section('description' , 'Get custom motorcycle patches with premium embroidery and durable materials. Perfect for jackets, vests, and gear. Choose from various shapes and sizes.
')
@section('meta_keywords'  , 'Custom Motorcycle Patches')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/motorcycle-cta.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <!-- LEFT SIDE CONTENT -->
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Stand Out with Our Premium <span class="c-text">Custom Motorcycle Patches</span> for Your Motorcycle Club
    </h1>
    <p class="ml-4 mt-3">
      If you are a member of a motorcycle club and are looking for fantastic embroidered motorcycle patches, you can reach out to us. Embroidered Patches Maker offers high-quality back and vest patches for your jackets, allowing you to show solidarity with fellow motorcycle enthusiasts. We can create terrific motorcycle club patches for you or your bike club.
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
      <a href="{{route('get-quote')}}" class="btn-order">Place An Order Now!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/motorcycle-cta.webp') }}" 
         alt="Custom Motorcycle Patches" title="Custom Motorcycle Patches"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">High Quality Motorcycle Patches We Made.</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded ">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/motorcycle-img1.webp')}}"
          alt="Motorcycle patches"
          title="Motorcycle patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/motorcycle-img2.webp')}}"
          alt="Motorcycle patches"
          title="Motorcycle patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/motorcycle-img3.webp')}}"
          alt="Motorcycle patches"
          title="Motorcycle patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/motorcycle-img4.webp')}}"
          alt="Motorcycle patches"
          title="Motorcycle patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/motorcycle-img5.webp')}}"
          alt="Motorcycle patches"
          title="Motorcycle patches"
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
              Ride With Pride Wearing Our Best Custom Embroidered Motorcycle Patches</h2>
              <p class="text-base text-black">
                Create your custom patch with text or logo to showcase your unique biker identity. We provide the best custom solutions, allowing you to choose your designs along with colors. You can expect to get finely crafted, detailed patches that resonate with your club's identity. Each piece is crafted with precision and durability in mind. These patches are perfect to add a touch of nostalgia to your gear, and who can handle it better than us? We have been a leading custom motorcycle patches provider in the market. Our name is renowned for providing the best solutions, which are not limited to motorcycle patches. We also provide quality <a href="{{route('soccer-patches')}}" class="link-stiling" bis_skin_checked="1">soccer patches</a> along with <a href="{{route('business-patches')}}" class="link-stiling" bis_skin_checked="1">business patches</a> with excellent customization options. 
              </p>
              <p class="text-base text-black my-2">
                Our biker patches have the spirit of motorcycle culture, and we have a collection of the best classic designs. You can choose any of them and modify them as per your taste. From skulls and eagles to iconic biker sayings, these patches feature traditional designs that can easily blend in with your taste. Make a statement with our personalized biker patches that are specifically customized to reflect your unique style. You can submit your requirements to receive a unique patch designed to be as unique as you are.
              </p>
             
					</div>
					<div class="" bis_skin_checked="1">
						<img src="{{asset('images/motorcycle-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Custom Embroidered Motorcycle Patches" title="Custom Embroidered Motorcycle Patches">
					</div>
				</div>
			</div>
	</div></section>
  <section class="overflow-hidden mb-4">
		<div class="container px-5 mx-auto py-8" bis_skin_checked="1">
			<div class="mx-4 lg:mx-12" bis_skin_checked="1">
				<div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-x-8" bis_skin_checked="1">
					<div class="order-last lg:order-first" bis_skin_checked="1">
						<img src="{{asset('images/motorcycle-patches2.webp')}}" alt="Motorcycle Patch Designer" title="Motorcycle Patch Designer" class="mx-auto w-[600px] mt-8">
					</div>
					<div bis_skin_checked="1">
						<h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
							Choose the Best Motorcycle Patch Designer Online to Get Modern Designs</h2>
						<p class="text-base text-black">
              Custom motorcycle patches are a great way to show membership in any motorcycle club. For riders who want to stay ahead of the latest trends, we offer the best solutions. With a collection of modern bike patches, we provide the perfect fit for any bike lover. Our contemporary designs feature catchy graphics along with attractive patterns that always add a fresh twist. We allow you to stand out from the crowd with quality custom biker patches that combine a modern touch with the spirit of the open road. You can choose to get the best custom motorcycle patches for vests to represent your identity on the road.
						</p>
						<p class="text-base text-black my-2">
            We not only provide motorcycle vest patches, but we also cater to every biker's need for custom patches. With our services, you can enhance the look of your helmet, backpack, saddlebag, and even your clothing with our wide range of custom motorcycle patches. Each patch is made with durable materials to ensure it withstands the rigors of the road and daily wear.  You can always keep your unique style on display, no matter where your bike takes you. You can also get modern designs for <a href="{{route('military-patches')}}" class="link-stiling" bis_skin_checked="1">military patches</a>, <a href="{{route('name-patches')}}" class="link-stiling" bis_skin_checked="1">name patches</a>, and <a href="{{route('pvc-patches')}}" class="link-stiling" bis_skin_checked="1">PVC patches</a>.
						</p>
						
					</div>
				</div>
			</div>
	</div>
	</section>
	
 @include('include.counter')

 @include('include.featured-section')


<section class="py-12 bg-section">
  <div class="mx-auto px-4">
    <div class="flex flex-col items-center text-center text-white">
      <h2 class="text-3xl font-bold ">
       Design Your Motorcycle Patch Exactly the Way You Imagine
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-motorcycle.webp')}}"
          alt="Design Your Motorcycle Patch"
          title="Design Your Motorcycle Patch"
          loading="lazy"
          class="w-full h-auto rounded"
          width="580"
          height="391"
        />
      </div>

      <div class="w-full flex flex-col justify-center space-y-6 text-white p-4 text-sm mt-6">
        <div>
          <span class="text-lg font-semibold block mb-5">1. Custom Sizes That Fit Every Gear Perfectly</span>
          <p class="mt-2">
            Our custom motorcycle patches can be designed for any gear with a wide range of size options. We set you free from oversized and mismatched designs and elevate your style with clean displays.
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Weatherproof Quality That Lasts the Ride</span>
          <p class="mt-2">
            Bike riders most likely face long trips with weather conditions that can be harsh. But not for our patches, as they are crafted with weather-resistant materials that don't wear down easily.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Heat-Cut Borders for Clean, Sharp Edges</span>
          <p class="mt-2">
            Messy patches can ruin the overall look. That is why we use precision heat cut technology to create clean borders that hold the shape. We ensure your motorcycle patch has a clean finish that stands out on any apparel.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Color Matching for Club Identity & Uniformity</span>
          <p class="mt-2">
            Represent your club with pride by getting our expert service. We ensure every color reflects your group identity accurately. We replicate your suggested colors with high accuracy to bring your design to life.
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
          <img src="{{asset('images/motorcycle-testimonial1.webp')}}" loading="lazy" alt="Michael David" title="Michael David">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Michael David</h4>
          <p class="">
            “I received exceptional service from start to finish. I shared my ideas with them, and they provided the best options very quickly. They accommodated every edit I requested and delivered the patches right on time. Highly recommended.”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/motorcycle-testimonial2.webp')}}" loading="lazy" alt="Philip Ross" title="Philip Ross">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Philip Ross</h4>
          <p class="">
            “It was an absolute pleasure to work with the team. They were quick to understand what I was looking for and presented the best collections. Their pricing is reasonable and less expensive than the previous place I had them made. ”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/motorcycle-testimonial3.webp')}}" loading="lazy" alt="James Bryan" title="James Bryan">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">James Bryan</h4>
          <p class="">
            “I received the vest patches from Embroidered Patches Maker on time. They were exactly as I ordered them. We gave them the basic colors and designs, and they produced it with high accuracy. I received the best service for a small order of 10 patches.”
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
  <div class="container mx-auto px-6 lg:px-28 grid grid-cols-1 lg:grid-cols-2 items-center gap-10 lg:gap-20 relative z-10">
    
    <!-- Left content -->
    <div class="lg:pl-8 mt-5 lg:mt-0 items-center">
      <h2 class="text-3xl font-bold mb-4 text-white">Best Custom Motorcycle Patches No Minimum - Designed for Flexibility</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
        Get the best custom motorcycle patches with no minimum order requirement. We give our clients complete design freedom without placing limits on quantity. We make it easy for every rider to get exactly what they envision, no matter the order size.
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
        src="{{ asset('images/motorcycle-header.webp') }}" 
        alt="Best Custom Motorcycle Patches" title="Best Custom Motorcycle Patches" 
        loading="lazy" 
        width="315px"
        height="315px"
        class="max-w-md object-contain object-right"
      />
    </div>

  </div>
</div>




@endsection