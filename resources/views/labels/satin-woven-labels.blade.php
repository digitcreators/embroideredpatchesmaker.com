@extends('include.main')
@section('title' , 'Order Custom Satin Woven Labels at Best Prices')
@section('description' , 'Let our team of experts create the best custom satin woven labels for you. Expect to receive the highest quality labels at cheap prices. Order today!
')
@section('meta_keywords'  , 'Custom Satin Woven Labels')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/wl-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Give Your Apparel a Premium Finish with Our <span class="c-text">Custom Satin Woven Labels</span>
    </h1>
    <p class="ml-4 mt-3">
        Our company is renowned for delivering premium quality satin clothing labels that are durable. Our satin woven labels come with a luxurious finish and precise weaving to ensure every label enhances your brand identity. Trust us for exceptional quality, as we have a reputation for delivering outstanding services throughout the United States.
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
    <img src="{{ asset('images/wl-header.webp') }}" 
         alt="Custom Satin Woven Labels" title="Custom Satin Woven Labels"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">High Quality Satin Woven Labels We Made</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded ">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/satin-img1.webp')}}"
          alt="Satin Woven Labels"
          title="Satin Woven Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/satin-img2.webp')}}"
          alt="Satin Woven Labels"
          title="Satin Woven Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/satin-img3.webp')}}"
          alt="Satin Woven Labels"
          title="Satin Woven Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/satin-img4.webp')}}"
          alt="Satin Woven Labels"
          title="Satin Woven Labels"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/satin-img5.webp')}}"
          alt="Satin Woven Labels"
          title="Satin Woven Labels"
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
        Place Your Order of Custom Satin Woven Labels With an Easy Process</h2>
        <p class="text-base text-black">
        If you are looking to get your custom satin labels without going through a hectic process, you are in the right place. We understand the need for convenience and have designed our order placement process with ease in mind. When you decide to get services from us, you are opting for a smooth process that delivers quality work in the end. You can reach out to us and place your order in a few clicks. All we want from you is the requirements of the task. You can submit them, and you will be offered a price quote. We promise, it will not be heavy on your pockets as we have kept our prices low. 
        </p>
        <p class="text-base text-black my-2">
        Once we receive confirmation of the payment, your work will be handled by the relevant expert, who will contact you to discuss further details. They can help you finalize your design and suggest changes if they are necessary. You can approve the design before production, as we provide mockups with unlimited revisions. Once you approve the mockup, the design will be on its way to be woven into luxurious satin. You can follow the same process to get our other services like 
        <a href="{{route('printed-satin-labels')}}" class="link-stiling" bis_skin_checked="1">printed satin labels</a>, <a href="{{route('woven-cotton-labels')}}" class="link-stiling" bis_skin_checked="1">woven cotton labels</a>, and many more. 
        </p>
       </div>
            <div class="" bis_skin_checked="1">
                <img src="{{asset('images/swl-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Custom Satin Woven Labels" title="Custom Satin Woven Labels">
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
                <img src="{{asset('images/swl-patches2.webp')}}" alt="Cheap Custom Satin Woven Labels" title="Cheap Custom Satin Woven Labels" class="mx-auto w-[600px] mt-8">
            </div>
    <div bis_skin_checked="1">
        <h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
        Dedicated Team Ready to Provide Cheap Custom Satin Woven Labels</h2>
        <p class="text-base text-black">
        We are aware that the quality and expertise matter, but they shouldn't come with a hefty price tag. We take pride in providing the best quality, cheap custom satin labels throughout the USA. Your search for affordable custom satin woven labels near me is going to end with us, as we are the ones offering exceptional services at unbeatable prices. Unlike other label companies, we don't charge hefty amounts even for small orders. You can get our satin woven labels in bulk as well as small batches, and we promise, the pricing will be reasonable. 
        </p>
        <p class="text-base text-black my-2">
        With each custom order, you get a dedicated representative who is committed to providing you with the best service. They will keep you updated on the progress, and you can reach out to them for any kind of help at any time. We offer a free sample for every woven label so you can see the colors and digitized designs prior to production. You can contact us with your requirements, requesting a custom price quote, and expect to receive a fair price quote for our services.
        Our affordable solutions go beyond satin labels as we also have cost-effective pricing for <a href="{{route('tyvek-labels')}}" class="link-stiling" bis_skin_checked="1">Tyvek labels</a> and <a href="{{route('cotton-labels')}}" class="link-stiling" bis_skin_checked="1">cotton labels</a>.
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
       Digitize Your Satin Cotton Labels Exactly the Way You Imagine
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-satin.webp')}}"
          alt="Digitize Your Satin Cotton Labels"
          title="Digitize Your Satin Cotton Labels"
          loading="lazy"
          class="w-full h-auto rounded"
          width="580"
          height="391"
        />
      </div>

      <div class="w-full flex flex-col justify-center space-y-6 text-white p-4 text-sm mt-6">
        <div>
          <span class="text-lg font-semibold block mb-5">1. Luxurious Satin Weave That Elevates Brand Image</span>
          <p class="mt-2">
            The smooth texture makes satin labels ideal for luxurious clothing. We craft these with precision, which conveys quality and enhances your brand's appeal.
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Raised Details for a Refined, Embroidered Look</span>
          <p class="mt-2">
            Our personalized satin woven clothing labels feature design elements that are visibly on the fabric. You can rest assured that your design will stand out gracefully with refined texture.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Fast Turnaround with Personalized Support</span>
          <p class="mt-2">
            Once your artwork is uploaded, our team gets to work quickly. You can expect to receive prompt assistance from our experts with fast turnaround without delays.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Crisp Lettering and Fine Design Precision</span>
          <p class="mt-2">
            We make it possible for your intricate designs to retain the details on fabric. We use precise weaving techniques to ensure every detail is reflected in the final product.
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
          <img src="{{asset('images/woven-testimonial1.webp')}}" loading="lazy" alt="Jim Kelly" title="Jim Kelly">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Jim Kelly</h4>
          <p class="">
            “I am very happy with my order. They have an easy process, and the best part is that they accept small orders. My request for a small order of satin woven labels was getting rejected by everyone. I am so glad I found Embrodered Patches Maker as the team provided the best quality satin woven labels at such a low price. ”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/woven-testimonial2.webp')}}" loading="lazy" alt="Larry Joseph" title="Larry Joseph">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Larry Joseph</h4>
          <p class="">
            “I had a great experience with Embroidered Patches Maker. I needed some help with customization as I was not satisfied with the design. I shared my concern with the team and they properly guided me for the changes. They helped me modify the design, which turned out beautifully on the fabric. The team was quick to respond and helpful in getting me exactly what I needed. ”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/woven-testimonial3.webp')}}" loading="lazy" alt="Marie Jack" title="Marie Jack">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Marie Jack</h4>
          <p class="">
            “I received my satin woven labels today. They look exactly as I wished. The design came out clearly with details. I was worried such details would be lost, but seeing them vivid on the fabric makes me satisfied. I recommend their services to everyone looking for quality custom satin woven labels in the USA.”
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
        If you have questions related to our services, you can easily reach out to us. Our dedicated team will promptly respond to your queries with proper guidance.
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
        src="{{ asset('images/wl-cta.webp') }}" 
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