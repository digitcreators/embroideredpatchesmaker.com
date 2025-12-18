@extends('include.main')
@section('title' , 'Expert Custom Vector Art Services for Logos and Graphics')
@section('description' , 'Looking for the best Custom Vector Art Services in the USA? We offer high-quality vector designs at affordable prices. Get professional results today!
')
@section('meta_keywords'  , 'Custom Vector Art Services')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/vector-art-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <!-- LEFT SIDE CONTENT -->
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Reliable <span class="c-text">Custom Vector Art Services</span> USA That Deliver Quality Every Time
    </h1>
    <p class="ml-4 mt-3">
      Embroidered Patches Maker is the top vector art service provider in the USA. Our agency is known for the quality work that we provide at minimal cost. We have the fastest turnaround and offer unlimited revisions until you are satisfied. We have been in the industry for over a decade and have gained a reputation for delivering excellence. 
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
    <img src="{{ asset('images/vector-art-header.webp') }}" 
         alt="Custom Vector Art Services USA" title="Custom Vector Art Services USA"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">Premium Quality Vector Art Work We Delivered</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded ">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/vector-img1.webp')}}"
          alt="Vector Art patches"
          title="Vector Art patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/vector-img2.webp')}}"
          alt="Vector Art patches"
          title="Vector Art patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/vector-img3.webp')}}"
          alt="Vector Art patches"
          title="Vector Art patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/vector-img4.webp')}}"
          alt="Vector Art patches"
          title="Vector Art patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/vector-img5.webp')}}"
          alt="Vector Art patches"
          title="Vector Art patches"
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
              Reliable Custom Vector Art Digitizing Services for Any Artwork in the USA</h2>
              <p class="text-base text-black">
                Embroidered Patches Maker specializes in converting any artwork into vector art with precision. We have a team of talented graphic designers who are adept at handling simple to complicated vector designs with perfection. They have handled challenging tasks that demand great expertise, so if you are worried about a complex design, you don't have to be. We are here to convert your artwork into vector art without any errors or slight changes in the design. We offer the best digitizing services and have emerged as the best artwork vectorization service providers in the USA. 
              </p>
              <p class="text-base text-black my-2">
                Our experts are matchless in their work when it comes to quality. We have built the foundation on trust by delivering quality services to our valuable clients. Our experts are always ready to hear your suggestions for custom vectors. They can turn any design into perfect artwork. This work requires exceptional expertise and is the reason we have selected the best experts to serve our clients. Our excellent expert solutions come with a reasonable price quote, so you can set yourself free from price concerns. Our quality solutions are not limited to vector art, as we also provide <a href="{{route('logo-digitizing')}}" class="link-stiling" bis_skin_checked="1">logo digitizing</a>, <a href="{{route('cap-digitizing')}}" class="link-stiling" bis_skin_checked="1">cap digitizing</a>, <a href="{{route('puff-digitizing')}}" class="link-stiling" bis_skin_checked="1">3D puff digitizing</a>, and many more services with perfection. 
              </p>
             
					</div>
					<div class="" bis_skin_checked="1">
						<img src="{{asset('images/va-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Artwork in the USA" title="Artwork in the USA">
					</div>
				</div>
			</div>
	</div></section>
  <section class="overflow-hidden mb-4">
		<div class="container px-5 mx-auto py-8" bis_skin_checked="1">
			<div class="mx-4 lg:mx-12" bis_skin_checked="1">
				<div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-x-8" bis_skin_checked="1">
					<div class="order-last lg:order-first" bis_skin_checked="1">
						<img src="{{asset('images/va-patches2.webp')}}" alt="Vector Artwork Services" title="Vector Artwork Services" class="mx-auto w-[600px] mt-8">
					</div>
					<div bis_skin_checked="1">
						<h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
							Choose Affordable Vector Artwork Services, Offering Maximum Benefits</h2>
						<p class="text-base text-black">
              Embroidered Patches Maker is a leading provider of vector digitizing services. We have the expertise to cater to any vector art need, regardless of shape and size. We can handle everything, and we promise you will receive price quotes that will be pocket-friendly. We meet your vector art needs, no matter how specific they may be. We not only handle your vector artwork with precision but also provide dedicated assistance to help you throughout the process. You can trust us, as we are here to deliver the maximum benefits of your investment. With our custom vector art services online, you can expect to get your queries resolved anytime.
						</p>
						<p class="text-base text-black my-2">
              We offer you the convenience of easy order placement through a straightforward process. All you have to do is share your requirements to get a reasonable price quote. Our experts will work on your ideas to provide a free sample by adhering to your requirements. You can request edits if required, as we provide the benefit of unlimited edits until you are satisfied. Once you approve the work, it is on the way to production. We keep you constantly updated on the progress, and you can relax and expect to get quality work with timely delivery. We also provide <a href="{{route('chenille-digitizing')}}" class="link-stiling" bis_skin_checked="1">chenille digitizing</a>, <a href="{{route('sleeve-digitizing')}}" class="link-stiling" bis_skin_checked="1">sleeve digitizing</a>, <a href="{{route('applique-digitizing')}}" class="link-stiling" bis_skin_checked="1">applique digitizing services</a>, and many more with maximum benefits.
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
       Design Your Vector Art Patch Exactly the Way You Imagine
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-vector.webp')}}"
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
          <span class="text-lg font-semibold block mb-5">1. Precision Tracing That Preserves Every Detail</span>
          <p class="mt-2">
            We trace your work with extreme accuracy. We don't rely on auto-tracing tools, and a skilled graphic designer manually traces each artwork. Our designers put in the effort to preserve the original charm.
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Customized Adjustments for Perfect Results</span>
          <p class="mt-2">
            We don't rely on generic approaches. We are aware that each work is unique and demands a unique approach that meets the specific requirements. We customize each design with room for adjustments.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Consistent Quality from Start to Finish</span>
          <p class="mt-2">
            Every vector file we create is checked for quality by our quality assurance team before it is delivered to our clients. We provide flawless vector files that reflect the original design with perfect clarity.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Feedback-Driven Revisions Until You Are Happy</span>
          <p class="mt-2">
            We always prioritize our client input and never fail to meet their expectations. We offer multiple revisions based on your feedback to ensure you are fully satisfied with the work. 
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
          <img src="{{asset('images/vector-testimonial1.webp')}}" loading="lazy" alt="John Anderson" title="John Anderson">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">John Anderson</h4>
          <p class="">
            “I am very satisfied with the expert vector art services the team provided. The design came out beautifully with the exact details I needed. The team delivered the work right on time, and I am impressed with their sense of responsibility. I highly recommend them to anyone looking for quality vector art solutions. ”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/vector-testimonial2.webp')}}" loading="lazy" alt="Amelia Hudsson" title="Amelia Hudsson">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Amelia Hudsson</h4>
          <p class="">
            “I would like to thank the team for the fantastic work they delivered. The design exceeded my expectations. I can tell they have put so much work into the design to make it perfect. I am very satisfied with the result. I will definitely reach out to Embroidered Patches Maker for related services.”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/vector-testimonial3.webp')}}" loading="lazy" alt="Taylor George" title="Taylor George">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Taylor George</h4>
          <p class="">
            “The team never fails to amaze me with exceptional work. I was looking for the best affordable vector art services, and they proved to be the most cost-effective service providers. They provided the work right on time and handled it exactly as I wanted.”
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
      <h2 class="text-3xl font-bold mb-4 text-white">Contact Us</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
        Your search for the best vector art services in the USA is likely to end with us. We are known to provide the best professional vector artwork conversion services online. 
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
        src="{{ asset('images/vector-art-cta.webp') }}" 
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