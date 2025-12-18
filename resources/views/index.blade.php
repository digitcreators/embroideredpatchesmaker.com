@extends('include.main')
@section('title' , 'Custom Embroidered Patches – Top Quality & Unique Designs')
@section('description' , 'Upgrade your style with premium custom embroidered patches, crafted with vibrant colors and fine stitching to showcase your unique look and personality.')
@section('meta_keywords'  , 'Custom Embroidered Patches')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/home-page-img.webp')
@section('canonical', config('app.url'))

@section('schema-script')
 <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "@yield('title')",
      "url": "@yield('canonical')",
      "logo": "https://embroideredpatchesmaker.com/public/images/embroidered-patches-maker-logo.webp",
      "sameAs": [
        "https://www.facebook.com/embroideredpatchesmaker/",
        "https://www.instagram.com/embroideredpatchesmaker/",
        "https://www.pinterest.com/embroideredpatchesmaker/"
      ]
    }
    </script>
@endsection

@section('content')
<style>
   
    .steps-box{
        width: 90px; 
        height: 90px; 
        margin-top: -45px;
        background: #02225d;
    }
    .bg-\[\#fef9f8\] {
        --tw-bg-opacity: 1;
        background-color: rgb(252 249 248);
    }
    .bg-\[\#f9e6e6\] {
        --tw-bg-opacity: 1;
        border: 1px solid #e1e0e0;
        background-color: rgb(150 160 179);
    }
   
   
    @media (max-width:767px){
        .main-section{
            background-image: none;
        }
    }
    


.bg-transparent {
    background-color: transparent !important;
}

.feature-icon {
    width: 100px;
    height: 100px;
    border-radius: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #02225d;
    padding: 10px;
}

.image-animation img {
    filter: drop-shadow(10px 10px 30px rgba(0, 0, 0, 0.7));
    animation: banner-img 0.9s ease-out infinite;
  }

  @keyframes banner-img {
    0% {
      transform: translateY(0) scale(1);
    }
    50% {
      transform: translateY(1px) scale(1.02);
    }
    100% {
      transform: translateY(0) scale(1);
    }
  }
  
  .slide-content {
    display: block !important !important;
    background: rgb(0 0 0 / 72%) !important;
    z-index: 2 !important;
    position: absolute !important;
    color: white !important;
    top: 58% !important;
    padding: 30px 37px !important;
    }
    
    
.sidebar-contact.active {
right: 0;
width: 50% !important;
}

@media (max-width: 576px) {
.sidebar-contact {
    right: -97%;
    width: 100%;
    height: 100%;
    box-shadow: none;
}
 
.sidebar-contact.active {
right: 0;
width: 98% !important;
height: auto;
top: 35%;
}
.prev-icon{
    top: 19rem;
    left: 4.25rem !important;
}
.next-icon{
    top: 19rem;
    right: 4.25rem !important;
}
}

 @media (max-width: 767px) {
  .slide-content {
    top: 42% !important;
    padding: 30px 37px !important;
  }
 }
  @media (min-width: 768px) {
  .md\:w-2\/3 {
    width: 66.666667%;
  }
}

@media (min-width: 1024px) {
  .lg\:w-2\/3 {
    width: 66.666667%;
  }
  
  .lg\:px-28 {
        padding-left: 7rem !important;
        padding-right: 7rem !important;
    }
}

.border-primary-one {
    border-bottom: 2px solid #ffffff !important;
}
 @media (min-width: 1200px) {
    .cta-sec .container {
        max-width: 1280px;
    }
}

</style>
<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <!-- LEFT SIDE CONTENT -->
  <div class="describe w-full lg:w-1/2 lg:pr-10 px-3">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Show Off Your Style with Our <span class="c-text">Custom Embroidered Patches</span> in USA
    </h1>

    <p class="ml-4 mt-3">
      Embroidered Patches Maker specializes in high-quality designs that endure daily wear and washing. Our premium custom embroidered patches stand out with vibrant colors, perfect stitching, and a personal touch. From basic logos to detailed artwork, we bring your imagination to life, certifying that every patch reflects your unique personality.
    </p>

    <div class="flex items-center space-x-2 mt-5 ml-4">
      <div class="flex items-center bg-gradient-to-r from-orange-500 to-gray-500">
        @for ($i = 0; $i < 5; $i++)
          <svg class="w-6 h-6 fill-current" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 .587l3.668 7.568 8.332 1.151-6.065 5.89 1.431 8.252-7.366-3.868-7.366 3.868 1.431-8.252-6.065-5.89 8.332-1.151z"/>
          </svg>
        @endfor
      </div>
      <span class="text-white">Excellent</span>
      <span class="text-white">10,000+ Reviews</span>
    </div>

    <div class="mt-5 mx-2 block lg:flex gap-2">
      <a href="{{route('get-quote')}}" class="btn-order">
        Buy Custom Embroidered Patches Online!
        <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
</div>


  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/home-page-img.webp') }}" 
         alt="Custom Embroidered Patches in USA" title="Custom Embroidered Patches in USA"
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
<section class="overflow-hidden py-6">
	<div class="px-5 container mx-auto lg:px-12">
			<div class="grid grid-cols-1 lg:grid-cols-2 lg:gap-x-4">

				<div data-aos="fade-right">
					<h2 class=" text-2xl text-red-500 mb-5 font-bold lg:w-[572px]">Add Personality and Color to Your Wardrobe Through Bespoke Embroidered Patches </h2>
					<p class="text-sm text-black">
            Searching for premium bespoke embroidered patches to give your clothing, bags, or uniforms a distinctive touch? With vivid colors and intricate designs, our custom embroidered patches service will help you to realize your ideas. We make long-lasting, striking patches that stand out, whether you need ones for your company, sports team, club, or special occasion.
					</p>
					<p class="py-3 text-sm text-black ">
            We use modern embroidery machines and premium threads to ensure flawless stitching and a professional-looking patch. Depending on how you want to attach your patches, you can select from several sizes, designs, and backing choices, including iron-on patches or Velcro patches. With our simple ordering process, you may share your own design or collaborate with our design team to produce a unique patch that perfectly fits your needs. We handle every stage to produce high-quality patches on schedule.
					</p>
          <p class=" text-sm text-black">
            Moreover, custom embroidered patches are a wonderful way to highlight your brand or personal style. They also make great presents that people would be happy to wear. Whether you require a small number of patches or a big batch, we offer reasonable prices without sacrificing quality. Contact us today to start designing your own unique embroidered patches. Let's turn your great ideas into long-lasting patches!
					</p>

				</div>
				<div class="lg:mt-[60px]" data-aos="fade-left">

					<!-- component -->
					<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
					<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

					<main class="grid  w-full place-content-center">
						<div x-data="imageSlider" x-init="startAutoSlide()" class="relative  max-w-2xl rounded-md p-2 sm:p-4 sm:mx-auto">
							<div class="absolute right-5 top-5 z-10 rounded-full bg-gray-600 px-2 text-center text-sm text-white hidden">
								<span x-text="currentIndex"></span>/<span x-text="images.length"></span>
							</div>

							<button @click="previous()" class="prev-icon absolute left-5 top-80 z-10 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-transparent" aria-label="previous">
								<i class="fas fa-chevron-left text-2xl font-bold text-gray-500" ></i>
							</button>

							<button @click="forward()" class="next-icon absolute right-5 top-80 z-10 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-transparent" aria-label="forward">
								<i class="fas fa-chevron-right text-2xl font-bold text-gray-500" ></i>
							</button>

							<div class="relative h-80" style="width: 25rem; ">
                                <div class="flex justify-center items-center"> 
    								<template x-for="(imageData, index) in images">
    									<div x-show="currentIndex == index + 1" x-transition:enter="transition transform duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition transform duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="absolute top-0">
    										 <img :src="imageData.url" :alt="imageData.alt" :title="imageData.title" loading="lazy" class="rounded-sm image_margin lazyload" >
    									</div>
    								</template>
    							</div>
    						</div>
					</main>
					<script>
						document.addEventListener("alpine:init", () => {
						  Alpine.data("imageSlider", () => ({
							currentIndex: 1,
							images: [
							    { url: "{{asset('images/slider-emb.webp')}}", alt: "Embroidered Patch", title: "Embroidered Patch" },
							    { url: "{{asset('images/slider-military.webp')}}", alt: "Chennile Patch", title: "Chennile Patch" },
							    { url: "{{asset('images/slider-hat.webp')}}", alt: "Hat Patch", title: "Hat Patch" },
							    { url: "{{asset('images/slider-iron.webp')}}", alt: "Iron Patch", title: "Iron Patch" },
							    { url: "{{asset('images/slider-name.webp')}}", alt: "Name Patch", title: "Name Patch" },
							    { url: "{{asset('images/slider-police.webp')}}", alt: "Police Patch", title: "Police Patch" },
							    { url: "{{asset('images/slider-fire.webp')}}", alt: "Fire Department Patch", title: "Fire Department Patch" },
							    { url: "{{asset('images/slider-motorcycle.webp')}}", alt: "Motorcycle Patch", title: "Motorcycle Patch" },
							    { url: "{{asset('images/slider-uni.webp')}}", alt: "Uniform Patch", title: "Uniform Patch" },
							    { url: "{{asset('images/slider-logo.webp')}}", alt: "Logo Patch", title: "Logo Patch" },

							],
                			previous() {
							  if (this.currentIndex > 1) {
								this.currentIndex = this.currentIndex - 1;
							  }
							},
							forward() {
							  if (this.currentIndex < this.images.length) {
								this.currentIndex = this.currentIndex + 1;
							  } else {
								this.currentIndex = 1; // Redirect to first image
							  }
							},
							startAutoSlide() {
							  this.autoSlideInterval = setInterval(() => {
								this.forward();
							  }, 3000); // Change image every 3 seconds
							},
							stopAutoSlide() {
							  clearInterval(this.autoSlideInterval);
							},
						  }));
						});
					</script>
					<!-- <img src="form-image.jpg" alt=""> -->
				</div>
			</div>


		</div>
	</div>

</section>

@include('include.best-patches')

<section class="free-features py-12 bg-white">
  <div class="mx-auto lg:px-28 px-4">
    <div class="flex justify-center">
      <div class="text-center">
        <h2 class="text-3xl font-bold text-red-600">
          Your One-Stop Shop for High-Quality Embroidered Patches.
        </h2>
      </div>
    </div>

    <div class="mt-10 flex flex-col lg:flex-row gap-4">
      <!-- Left Column -->
      <div class="" data-aos="fade-up">
        <img
          src="{{asset('images/sec-img4.webp')}}"
          alt="Custom Patches Online"
          loading="lazy"
          title="Custom Patches Online"
          class="w-full h-auto rounded shadow"
          width="739"
          height="434"
          style="box-shadow: 0px 0px 4px 1px #4e4e4e; border: 2px solid var(--color-primary)">
        <p class="mt-4 text-sm">
          Years of experience in producing attractive and long-lasting designs are a hallmark of our expert embroidered patch maker. We have you covered, whether you require patches for bags, jackets, clothes, or events. Every patch is meticulously created using strong threads and neat stitching, making them resilient for everyday use.
        </p>
        <div class="mt-4">
        <a href="{{route('get-quote')}}" bis_skin_checked="1">
          <button class="bg-btn  p-2 leading-[21px] cursor-pointer font-bold">Order Custom Patches Online!</button></a>
        </div>
      </div>

      <!-- Right Column -->
      <div class="w-full space-y-6" data-aos="fade-down">
  <!-- Box 1 -->
  <div class="box flex flex-col items-center bg-gray-50 p-6 rounded-lg shadow">
    <img
      src="{{asset('images/sports.webp')}}"
      alt="Sports Patch" title="Sports Patch"
      loading="lazy"
      class="rounded"
      width="100px" height="70px"
    >
    <div class="text-center">
      <span class="block text-lg font-semibold text-white">Sports Events</span>
      <p class="mt-2 ">
        Teams, athletes, and supporters will find our embroidered patches ideal.
        Show support for your favourite team by embellishing jackets, bags, or uniforms
        with patches. They're a great means to support your team!
      </p>
    </div>
  </div>

  <!-- Box 2 -->
  <div class="box flex flex-col items-center bg-gray-50 p-6 rounded-lg shadow">
    <img
      src="{{asset('images/outfit.webp')}}"
      alt="Outfit Patch" title="Outfit Patch"
      loading="lazy"
      class="rounded"
      width="100px" height="70px"
    >
    <div class="text-center">
      <span class="block text-lg font-semibold text-white">Style Your Outfit</span>
      <p class="mt-2 ">
        Want to add a personal touch to your clothes? Add our fashionable embroidered
        patches on hats, jeans, or shirts. It's a great way to show your flair and stand apart.
      </p>
    </div>
  </div>

  <!-- Box 3 -->
  <div class="box flex flex-col items-center bg-gray-50 p-6 rounded-lg shadow">
    <img
      src="{{asset('images/Branding-Patch.webp')}}"
      alt="Branding Patch" title="Branding Patch"
      loading="lazy"
      class="rounded"
      width="100px" height="70px"
    >
    <div class="text-center">
      <span class="block text-lg font-semibold text-white">Promotion and Branding</span>
      <p class="mt-2 ">
        For advertising your company or brand, custom embroidered patches with your
        logo or name are a good option. They help individuals understand your brand
        and create a lasting impression.
      </p>
    </div>
  </div>
</div>

    </div>
  </div>
</section>

<section id="section_293226685" class="relative w-full">
  <div class="relative z-10 w-full bg-black/50 text-white p-4 sm:p-6 md:p-10 flex flex-col justify-center items-center py-8 text-center">
      <div data-aos="fade-down">
    <h3 class="text-3xl sm:text-3xl md:text-4xl font-bold mb-4">Why Choose Embroidered Patches Maker?</h3>

    <img
      src="{{asset('images/light-line.png')}}"
      alt="line" title="line"
      loading="lazy"
      title="line"
      class="mx-auto mb-3 sm:mb-4"
      width="250"
      height="11"
    />

    <p class="max-w-2xl text-sm sm:text-base text-white mb-4">
      One of the top patch creators in the USA, we have been delighting customers for years. Our patches are designed to fit your demands. We specialize in producing large quantities of premium, bespoke patches for various industries. Our combination of high-quality, innovative designs and warm customer service sets us apart. With a broad portfolio that showcases our work, we have established a strong reputation. Embroidered Patches Maker is the name to rely on for fashionable and stunning patches.
    </p>
    <p class="font-bold text-base text-white mb-6 highlight-text">Design Your Own Patch In a Few Clicks</p>
</div>

    <!-- Features Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4 w-full " data-aos="fade-up">
      <!-- Repeat these for each feature -->
      <div class="flex flex-col items-center text-center space-y-2">
          <div class="image-animation">
        <img src="{{asset('images/cheap.png')}}" alt="Cheap Custom Patches" title="Cheap Custom Patches" loading="lazy" class="sm:w-[35%]" />
        </div>
        <p class="text-white font-bold text-base">Cheap Custom Patches</p>
      </div>
      <div class="flex flex-col items-center text-center space-y-2">
          <div class="image-animation">
          <img src="{{asset('images/quality.png')}}" alt="Premium Quality" title="Premium Quality" loading="lazy" class="sm:w-[35%]" />
          </div>
          <p class="text-white font-bold text-base">Premium Quality</p>
        </div>

        <!-- Item 3 -->
        <div class="flex flex-col items-center text-center space-y-2">
            <div class="image-animation">
          <img src="{{asset('images/on-time.png')}}" alt="On-Time Delivery" title="On-Time Delivery" loading="lazy" class="sm:w-[35%]" />
          </div>
          <p class="text-white font-bold text-base">On-Time Delivery</p>
        </div>

        <!-- Item 4 -->
        <div class="flex flex-col items-center text-center space-y-2">
            <div class="image-animation">
          <img src="{{asset('images/csr.png')}}" alt="24/7 Support" title="24/7 Support" loading="lazy" class="sm:w-[35%]" />
          </div>
          <p class="text-white font-bold text-base">24/7 Support</p>
        </div>
    </div>
  </div>
</section>



<section class="py-12 bg-section">
  <div class="mx-auto px-4">
    <div class="flex flex-col items-center text-center text-white">
      <h2 class="text-3xl font-bold ">
        Order Embroidered Patches for Any Design of Your Choice
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-home.webp')}}"
          alt="Embroidered Patches"
          title="Embroidered Patches"
          loading="lazy"
          class="w-full h-auto rounded"
          width="580"
          height="391"
        />
      </div>

      <div class="w-full flex flex-col justify-center space-y-6 text-white p-4 text-sm mt-6">
        <div>
          <span class="text-lg font-semibold block mb-5">1. Superior Materials for Durable Patches</span>
          <p class="mt-2">
          We begin with high-grade materials able to sustain daily use and still look fantastic. Using lively, vibrant threads, we guarantee every patch maintains its texture and brightness over time.
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Refined Craftsmanship for Exact Design Accuracy</span>
          <p class="mt-2">
            Have a difficult design? Nothing is impossible here. With great care, our skilled embroidery team meticulously captures every detail, accurately and skillfully bringing your idea to life.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Strong Texture for Simple Application and Longevity</span>
          <p class="mt-2">
            Every patch has a strong, fabric-friendly backing that facilitates easy and safe application. The outcome is a patch that maintains position, looks tidy, and is durable.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Perfect Detailing That Makes Your Design a Reality</span>
          <p class="mt-2">
            Regardless of how original or complex your concept is, we have it covered. Simply send us your idea or concept, and our professionals will create a beautiful embroidered patch using excellent skill.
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

<div id="leatherpatches_05-7-3" class="flex flex-col p-6 bg-white rounded-lg shadow-lg py-10">
 <div class="flex items-center justify-between mb-4 lg:px-28">
  <h3 class="text-2xl font-bold text-black">
    Our Eye-Catching Embroidered Patches that Add a Bold Flair 
  </h3>
  <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded ">
    Quote Now
  </a>
</div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/emb-img.webp')}}"
          alt="Embroidery patches"
          title="Embroidery patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/emb-img2.webp')}}"
          alt="Embroidery patches"
          title="Embroidery patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/emb-img3.webp')}}"
          alt="Embroidery patches"
          title="Embroidery patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/emb-img4.webp')}}"
          alt="Embroidery patches"
          title="Embroidery patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/emb-img5.webp')}}"
          alt="Embroidery patches"
          title="Embroidery patches"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>
    </div>
  </div>

  
</div>


<section class="faqs simple-content py-16">
  <div class=" mx-auto px-6 lg:px-20">
    <div class="text-center mb-10">
    
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 gap-8">
      
      <!-- Column 1 -->
      <div class="content text-white">
        <h2 class="text-2xl font-semibold">Patch Up Your Look with Durable and Distinctive Embroidered Patches in USA</h2>
        <p class="pt-3 leading-relaxed">
          Custom embroidered patches offer a unique way to represent your team, express yourself, or advance your business. Our embroidery patch service makes it easy and inexpensive. We focus on producing long-lasting, aesthetically pleasing patches. Using premium threads and fabrics, our team guarantees that every patch is painstakingly sewn with creativity and attention to detail. We can transform any design into a patch you will proudly wear, whether you want bold logo patches or uniform patches.
        </p>
        <p class="pt-3 leading-relaxed">
          Furthermore, we provide several backing choices, so you may select what best suits your needs among our many shapes and sizes. You can share your concept with us or upload your own design, and our designers will help make it a reality. Our bespoke embroidered patches provide flair and professionalism. With no minimum order needed, anyone can easily order our services. So, let’s get started today—simple process, quick delivery, and amazing results.
        </p>
      </div>

      <!-- Column 2 -->
      <div class="content text-white">
        <h2 class="text-2xl font-semibold">Custom-Made Embroidered Patches That Speak Your Style</h2>
        <p class="pt-3 leading-relaxed">
          Looking to make your brand, team, or concept memorable? Custom-made embroidered patches are a fun way to do just that. Whether it's for your clothing company or a special event, a properly created patch speaks volumes without a single word. We not only sew but also tell stories through threads. Every patch is made with bold colors and meticulous textures that vividly bring your idea to life.
        </p>
        <p class="pt-3 leading-relaxed">
          Moreover, even if you have a rough sketch in your mind, we will handle it. Simply tell us your idea, and we'll assist you in refining it into something creative and original. We also provide some really great options such as metallic shine, glowing-in-the-dark thread, textured layers, etc. Besides, small orders are no issue. Need urgent delivery services? That is no problem. We will take care of it without compromising the quality of your patches.
        </p>
      </div>

      <!-- Column 3 -->
      <div class="content text-white">
        <h2 class="text-2xl font-semibold">Make Every Stitch Count with Affordable Embroidered Patches</h2>
        <p class="pt-3 leading-relaxed">
          Are you looking for personalized embroidered patches that won't cost a fortune? You've come to the right place! Our patch makers in the USA provide high-quality patches without the costly price tag. We make it simple and inexpensive, whether you require patches for your business, sports team, or personal use. Regardless of budget, we want to assist everyone in showing their identity via beautiful, artistic patches.
        </p>
        <p class="pt-3 leading-relaxed">
          Just share your thoughts, and we'll help make them a reality. From jacket patches to hat patches, we guarantee every patch is bright, vibrant, and long-lasting. Our helpful team can assist you in creating one, at no additional expense—even if you don't have a design prepared. We use excellent threads and fabrics while maintaining affordable pricing. We guarantee comprehensive assistance throughout the process and rapid delivery. So, if you seek affordable embroidered patches made in the USA with excellent customer support, we have you covered. Together, let's create something incredible without exceeding your budget!
        </p>
      </div>

      <!-- Column 4 -->
      <div class="content text-white">
        <h2 class="text-2xl font-semibold">Craft Your Signature Look with Our Personalized Embroidered Patches USA</h2>
        <p class="pt-3 leading-relaxed">
          Do you have a great idea that you want to share? Our patch makers in the USA can help you realize it. We don’t just make regular patches, but create each one with care and creativity using high-quality and long-lasting threads. Our embroidered patches in USA are perfect for bags, clothes, hats, jackets, and more. They will grab attention wherever you stick them. The best part is that you can select size, color, shape, and style according to your preferences. Whether you want it bold, simple, or bright is up to you.
        </p>
        <p class="pt-3 leading-relaxed">
          In addition to that, people have always come to us to order custom embroidered patches and have always been satisfied with the results. Many brands, bikers, and hobbyists now trust us to help them turn their ideas into wonderful patches. So, if you want to promote your brand or just want to show off your identity, go for our personalized embroidered patches.
        </p>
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
          <img src="{{asset('images/home-testimonial1.webp')}}" loading="lazy" alt="Smith" title="Smith">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Smith</h4>
          <p class="">
            "I just had a rough idea. The team brought it to reality far better than I could have dreamed. The colors are bright, the stitching is neat, and the quality seems amazing. They also helped me tweak the size for a more appealing look. I will be back for more certainly!"
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/home-testimonial2.webp')}}" loading="lazy" alt="Elena" title="Elena">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Elena </h4>
          <p class="">
            "I needed patches urgently for our event, and they came through on schedule without sacrificing quality. The service was inexpensive, quick, and pleasant. The outcome thrilled everyone!
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/home-testimonial3.webp')}}" loading="lazy" alt="Taylor" title="Taylor">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Taylor</h4>
          <p class="">
            "I asked for bespoke patches for my bike club, and they hit every aspect perfectly. My design changes required the team to exercise great patience. The patches are attractive and long-lasting. I would highly recommend their services!”
          </p>
          
        </div>
       </div>
       
    </div>   
       <div class="mb-6 mx-2 block justify-center flex gap-2">
        <a href="{{route('reviews')}}" class="bg-btn  p-2 leading-[21px] cursor-pointer font-bold ">
           Read All Reviews
          </a>
    </div>

<section class="faqs-sec py-10 relative overflow-hidden">
   <h3 class="text-center py-6 text-2xl font-bold">
        <span class="text-black text-3xl">Frequently <span class="text-red-500">Asked</span> Questions</span>
      </h3>
  <div class="container mx-auto px-5 grid lg:grid-cols-2 grid-cols-1 gap-10 items-center">
   
    <div class="w-[95%] mx-auto" data-aos="fade-left">
      <details class="mb-3 border rounded">
          <summary class="cursor-pointer font-semibold py-4 px-3 flex justify-between items-center">
            <span>How do I get started with ordering custom embroidered patches in the USA?</span>
            <span class="toggle-icon text-lg font-bold"></span>
          </summary>
          <div class="answer px-3 py-4 text-sm ">
            To order custom embroidered patches in the USA, share your design, size, and quantity with us. We'll provide a free quote and send a digital proof before production begins.
          </div>
        </details>

        <details class="mb-3 border rounded">
        <summary class="cursor-pointer font-semibold w-full py-4 px-3 leading-6 flex justify-between items-center">
          <div class="flex items-start gap-2">
            <span>Can I get a sample before placing a bulk order for custom patches?</span>
          </div>
          <span class="toggle-icon text-lg font-bold"></span>
        </summary>
        <div class="answer flex items-start gap-2 px-3 py-4 text-sm ">
          <span>
            Yes, you can get a sample before placing a bulk order for custom patches. You can review the design and ask us to make any changes.
           </span>
        </div>
      </details>
       <details class="mb-3 border rounded">
        <summary class="cursor-pointer font-semibold w-full py-4 px-3 leading-6 flex justify-between items-center">
          <div class="flex items-start gap-2">
            <span>What is the average turnaround time for custom patches in the US?</span>
          </div>
          <span class="toggle-icon text-lg font-bold"></span>
        </summary>
        <div class="answer flex items-start gap-2 px-3 py-4 text-sm ">
          <span>
            Well, it depends on the complexity of the design and the size of the order. However, we always deliver in the specified timeframe and handle both small and bulk orders. You can also order urgent delivery services if you need it fast.
          </span>
        </div>
      </details>
       <details class="mb-3 border rounded">
        <summary class="cursor-pointer font-semibold w-full py-4 px-3 leading-6 flex justify-between items-center">
          <div class="flex items-start gap-2">
            <span>Do you offer custom embroidered patches with no minimum order?</span>
          </div>
          <span class="toggle-icon text-lg font-bold"></span>
        </summary>
        <div class="answer flex items-start gap-2 px-3 py-4 text-sm ">
          <span>
            Yes, we offer custom embroidered patches with no minimum order, so you can also order a single patch.
          </span>
        </div>
      </details>
       <details class="mb-3 border rounded">
        <summary class="cursor-pointer font-semibold w-full py-4 px-3 leading-6 flex justify-between items-center">
          <div class="flex items-start gap-2">
            <span>Are your embroidered patches machine washable?</span>
          </div>
          <span class="toggle-icon text-lg font-bold"></span>
        </summary>
        <div class="answer flex items-start gap-2 px-3 py-4 text-sm ">
          <span>
            Yes, our embroidered patches are machine washable. They are made of long-lasting material that does not fade even after several washes.
          </span>
        </div>
      </details>

      <details class="mb-3 border rounded">
        <summary class="cursor-pointer font-semibold w-full py-4 px-3 leading-6 flex justify-between items-center">
          <div class="flex items-start gap-2">
            <span>What if I need changes to my patch design after submitting it?</span>
          </div>
          <span class="toggle-icon text-lg font-bold"></span>
        </summary>
        <div class="answer flex items-start gap-2 px-3 py-4 text-sm ">
          <span>
            If you need to make changes to your patch design after submitting it, just let us know, and we will work on it before production begins.
          </span>
        </div>
      </details>
       <details class="mb-3 border rounded">
        <summary class="cursor-pointer font-semibold w-full py-4 px-3 leading-6 flex justify-between items-center">
          <div class="flex items-start gap-2">
            <span>How do I choose the right size for my embroidered patch?</span>
          </div>
          <span class="toggle-icon text-lg font-bold"></span>
        </summary>
        <div class="answer flex items-start gap-2 px-3 py-4 text-sm ">
          <span>
            It depends on the design and placement of your patch. Our team can guide you on it.
          </span>
        </div>
      </details>
      <details class="mb-3 border rounded">
        <summary class="cursor-pointer font-semibold w-full py-4 px-3 leading-6 flex justify-between items-center">
          <div class="flex items-start gap-2">
            <span>Can you help me create a custom patch if I only have a rough idea?</span>
          </div>
          <span class="toggle-icon text-lg font-bold"></span>
        </summary>
        <div class="answer flex items-start gap-2 px-3 py-4 text-sm ">
          <span>
          Yes, we can help you create a custom embroidered patch even if you have a rough sketch or idea. Our team will work with you to produce a patch that you will love.
          </span>
        </div>
      </details>
       
    </div>

    <div>
      <div class="w-[95%] mx-auto" data-aos="fade-right">
        <!-- Example FAQ Item -->
       
       <details class="mb-3 border rounded">
        <summary class="cursor-pointer font-semibold w-full py-4 px-3 leading-6 flex justify-between items-center">
          <div class="flex items-start gap-2">
            <span>Can I order patches in multiple sizes or designs in one order?</span>
          </div>
          <span class="toggle-icon text-lg font-bold"></span>
        </summary>
        <div class="answer flex items-start gap-2 px-3 py-4 text-sm ">
          <span>
            Yes, you can order patches in multiple sizes or designs in one order. Simply share your requirements, and we will tailor the order. 
          </span>
        </div>
      </details>
       <details class="mb-3 border rounded">
        <summary class="cursor-pointer font-semibold w-full py-4 px-3 leading-6 flex justify-between items-center">
          <div class="flex items-start gap-2">
            <span>What is the difference between 50%, 75%, and 100% embroidery coverage?</span>
          </div>
          <span class="toggle-icon text-lg font-bold"></span>
        </summary>
        <div class="answer flex items-start gap-2 px-3 py-4 text-sm ">
          <span>
            The percentage shows how much of the patch is covered with embroidery. 50% means more background fabric, while 100% means full embroidery coverage.
          </span>
        </div>
      </details>
       <details class="mb-3 border rounded">
        <summary class="cursor-pointer font-semibold w-full py-4 px-3 leading-6 flex justify-between items-center">
          <div class="flex items-start gap-2">
            <span>How durable are your embroidered patches over time and washing?</span>
          </div>
          <span class="toggle-icon text-lg font-bold"></span>
        </summary>
        <div class="answer flex items-start gap-2 px-3 py-4 text-sm ">
          <span>
            Our embroidered patches are made with premium-quality threads and backing, so they stay vibrant and last for years, even after regular washing.
        </span>
        </div>
      </details>
       <details class="mb-3 border rounded">
        <summary class="cursor-pointer font-semibold w-full py-4 px-3 leading-6 flex justify-between items-center">
          <div class="flex items-start gap-2">
            <span>Can I reorder the same custom patches without resubmitting my design?</span>
          </div>
          <span class="toggle-icon text-lg font-bold"></span>
        </summary>
        <div class="answer flex items-start gap-2 px-3 py-4 text-sm ">
          <span>
            Yes, you can order the same custom patches without resubmitting your design. We keep your files saved for quick reordering.
          </span>
        </div>
      </details>
       <details class="mb-3 border rounded">
        <summary class="cursor-pointer font-semibold w-full py-4 px-3 leading-6 flex justify-between items-center">
          <div class="flex items-start gap-2">
            <span>Do you offer eco-friendly or sustainable patch materials?</span>
          </div>
          <span class="toggle-icon text-lg font-bold"></span>
        </summary>
        <div class="answer flex items-start gap-2 px-3 py-4 text-sm ">
          <span>
            Yes, we offer eco-friendly or sustainable patch materials to help reduce the harmful impact on the environment, while maintaining quality and durability.
          </span>
        </div>
      </details>
      <details class="mb-3 border rounded">
        <summary class="cursor-pointer font-semibold w-full py-4 px-3 leading-6 flex justify-between items-center">
          <div class="flex items-start gap-2">
            <span>What is the minimum quantity for wholesale embroidered patches?</span>
          </div>
          <span class="toggle-icon text-lg font-bold"></span>
        </summary>
        <div class="answer flex items-start gap-2 px-3 py-4 text-sm ">
          <span>
            Well, it depends on the design and customization needs. However, the minimum quantity of custom embroidered patches wholesale usually starts at 50 pieces.
          </span>
        </div>
      </details>
      <details class="mb-3 border rounded">
        <summary class="cursor-pointer font-semibold w-full py-4 px-3 leading-6 flex justify-between items-center">
          <div class="flex items-start gap-2">
            <span>I need patches urgently for an event. Can you deliver that fast in the USA?</span>
          </div>
          <span class="toggle-icon text-lg font-bold"></span>
        </summary>
        <div class="answer flex items-start gap-2 px-3 py-4 text-sm ">
          <span>
            Yes, we can deliver fast in the USA. Just share your design and deadline, and we will see if quick delivery is possible for your order.
          </span>
        </div>
      </details>
      <details class="mb-3 border rounded">
        <summary class="cursor-pointer font-semibold w-full py-4 px-3 leading-6 flex justify-between items-center">
          <div class="flex items-start gap-2">
            <span>Do you offer rush delivery for embroidered patches in the United States?</span>
          </div>
          <span class="toggle-icon text-lg font-bold"></span>
        </summary>
        <div class="answer flex items-start gap-2 px-3 py-4 text-sm ">
          <span>
            Yes, we offer rush delivery for embroidered patches in the United States with a turnaround time as fast as 1 to 5 days.
          </span>
        </div>
      </details>

        <!-- Add your other <details> items below -->
      </div>
    </div>

  </div>
</section>
<div class="cta-sec relative overflow-hidden ">
  <div class="container mx-auto px-6 lg:px-28 grid grid-cols-1 lg:grid-cols-2 items-center gap-10 lg:gap-20 relative z-10">
    
    <!-- Left content -->
    <div class="lg:pl-8 mt-5 lg:mt-0 items-center">
      <h2 class="text-3xl font-bold mb-4 text-white">Start Designing Today!</h2>
      <p class="text-white text-sm leading-relaxed max-w-md">
        Share your style tastes and ideas with our skilled designers. They will make one-of-a-kind, visually appealing embroidered patches that remain fashionable and timeless.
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
        src="{{ asset('images/cta-sec-home.webp') }}" 
        alt="Start Designing Today!" title="Start Designing Today!" 
        loading="lazy" 
        width="315px"
        height="315px"
        class="max-w-md object-contain object-right"
      />
    </div>

  </div>
</div>




@endsection