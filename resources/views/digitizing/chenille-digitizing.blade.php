@extends('include.main')
@section('title' , 'Chenille Digitizing Services for High-Detail Custom Patches')
@section('description' , 'Transform your designs into high-quality chenille embroidery with our expert chenille digitizing services. We digitize designs with accuracy and speed.
')
@section('meta_keywords'  , 'Chenille Digitizing Services')
@section('heroBackgroundImage', 'https://embroideredpatchesmaker.com/public/images/chenille-header.webp')
@section('canonical', config('app.url') . Request::path() )

@section('content')

<div class="banner-box bg-cover bg-center text-white" id="home_10-7-0">
    <div class="home">
        <div class="py-10">
            <div class="modal-box lg:px-20 flex flex-col lg:flex-row items-center">
  
  <div class="describe w-full lg:w-1/2 lg:pr-10">
    <h1 class="text-4xl font-semibold mb-4 ml-4">
      Transform Your Designs with Our Best <span class="c-text">Chenille Digitizing Services USA</span>
    </h1>
    <p class="ml-4 mt-3">
        Embroidered Patches Maker is a renowned chenille embroidery digitizing company with over a decade of experience. Our chenille digitizing services are backed by experts in the field who utilize their expertise to provide our clients with the best possible solutions. Count on them for any complex design and expert services.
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
      <a href="{{route('get-quote')}}" class="btn-order">Hire Our Experts Now!
      <span class="icon-box"><i class="fa fa-chevron-right"></i></span>
      </a>
    </div>
  </div>

  <!-- RIGHT SIDE IMAGE -->
  <div class="lg:w-1/2 w-full flex justify-center mt-6 lg:mt-0">
    <img src="{{ asset('images/chenille-header.webp') }}" 
         alt="Best Chenille Digitizing Services USA" title="Best Chenille Digitizing Services USA"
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
    <h3 class="text-2xl font-bold text-black text-center mb-4">High Quality Chenille Digitizing Projects We Handled</h3>
     <a href="{{route('get-quote')}}" class="bg-btn hidden md:block  px-6 py-2 rounded">
    Quote Now
  </a>
  </div>

  <div class="order-1 mt-6">
    <div class="grid gap-4 lg:px-20" style="grid-template-columns: 1.53fr 1fr 1fr;">
      <!-- Main Image -->
      <div class="w-full" style="width: 100%; grid-row-start: span 2;">
        <img
          src="{{asset('images/chenille-img1.webp')}}"
          alt="Chenille Digitizing"
          title="Chenille Digitizing"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <!-- Other Images -->
      <div class="w-full">
        <img
          src="{{asset('images/chenille-img2.webp')}}"
          alt="Chenille Digitizing"
          title="Chenille Digitizing"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/chenille-img3.webp')}}"
          alt="Chenille Digitizing"
          title="Chenille Digitizing"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/chenille-img4.webp')}}"
          alt="Chenille Digitizing"
          title="Chenille Digitizing"
          class="w-full h-full rounded-lg object-cover"
          loading="lazy"
          draggable="false"
        />
      </div>

      <div class="w-full">
        <img
          src="{{asset('images/chenille-img5.webp')}}"
          alt="Chenille Digitizing"
          title="Chenille Digitizing"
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
        Offering Unmatched Customization with Chenille Embroidery Digitizing Service</h2>
        <p class="text-base text-black">
        Embroidered Patches Maker is the pride of governing the customization sphere by offering unlimited possibilities for customization. You can have a look at our previous creations to have an idea of how we have managed to personalize each masterpiece. We cater to chenille letter embroidery, <a href="{{route('logo-digitizing')}}" class="link-stiling" bis_skin_checked="1">logo digitizing</a>, <a href="{{route('name-patches')}}" class="link-stiling" bis_skin_checked="1">name patches</a>, <a href="{{route('morale-patches')}}" class="link-stiling" bis_skin_checked="1">morale patches</a>, and many more with innovation. Our chenille embroidered patches are sure to impress, as we bring every artwork to life with meticulous attention to detail. You will forget about losing the details that are more often associated with chenille patches. 
        </p>
        <p class="text-base text-black my-2">
        Our custom embroidery patches have gained tremendous popularity in the industry. We not only promise customization but deliver it with our client-centric approach. Our clients pick their desired specifications, and our team gets back to work to translate them into perfect chenille embroidery patches. We have a transparent process, and before the final printing, the design is approved by the client. This is to ensure that they are fully satisfied with the work, and if they are not, they can request edits. The best part of this is that we provide unlimited revisions without charging extra to our clients. Place your order and expect to receive the work that will exceed your expectations. 
        </p>
        
            </div>
            <div class="" bis_skin_checked="1">
                <img src="{{asset('images/chenille-patch.webp')}}" class="mx-auto w-[600px] mt-8 lg:mt-0" alt="Chenille Embroidery Digitizing" title="Chenille Embroidery Digitizing">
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
                <img src="{{asset('images/chenille-patches2.webp')}}" alt="Chenille Embroidery Digitizing" title="Chenille Embroidery Digitizing" class="mx-auto w-[600px] mt-8">
            </div>
    <div bis_skin_checked="1">
        <h2 class=" text-2xl text-red-600 mb-6 font-bold uppercase">
        Perfection in Every Step with Our Chenille Embroidery Digitizing Services</h2>
        <p class="text-base text-black">
        Our extensive experience in chenille embroidery digitizing has enabled us to provide quality solutions for every order. Being the best chenille embroidery digitizing company in the USA, we have designed our process to ensure perfection at every step. When you decide to get our services, you will have to go through an easy process to place your order. Just let us know the requirements, and our experts will get back to you as soon as possible. They will inspect every possible detail and will take you into the loop to bring your design to life. Every parameter is thoroughly assessed to ensure the delivery of your desired results. 
        </p>
        <p class="text-base text-black my-2">
        Our digitizing experts use advanced software to transform your designs into precise embroidery files. With this, you can rest assured your vision will be perfectly captured. After the designs are completed, each work is inspected by our quality assurance team. Quality is at the heart of everything we do, and through this inspection, we ensure every detail is perfect so that our clients receive the best digitizing work. This process is the same for other digitizing services we provide, including but not limited to <a href="{{route('cap-digitizing')}}" class="link-stiling" bis_skin_checked="1">cap digitizing</a>, <a href="{{route('applique-digitizing')}}" class="link-stiling" bis_skin_checked="1">applique digitizing</a>, and <a href="{{route('jacket-back-digitizing')}}" class="link-stiling" bis_skin_checked="1">jacket back digitizing</a>. 
        </p>
        
    </div>
        </div>
    </div>
</div>
</section>
	
 @include('include.counter-2')

 @include('include.featured-section')


<section class="py-12 bg-section">
  <div class="mx-auto px-4">
    <div class="flex flex-col items-center text-center text-white">
      <h2 class="text-3xl font-bold ">
       Design Your Chenille Digitizing Patch Exactly the Way You Imagine
      </h2>
    </div>

    <div class="mt-8 flex flex-col lg:flex-row gap-8">
      <div class="w-full">
        <img
          src="{{asset('images/3D-chenille.webp')}}"
          alt="Design Your Chenille Digitizing Patch"
          title="Design Your Chenille Digitizing Patch"
          loading="lazy"
          class="w-full h-auto rounded"
          width="580"
          height="391"
        />
      </div>

      <div class="w-full flex flex-col justify-center space-y-6 text-white p-4 text-sm mt-6">
        <div>
          <span class="text-lg font-semibold block mb-5">1. Fluffy Texture That Adds Depth & Dimension</span>
          <p class="mt-2">
            Chenille digitizing gives your designs a raised texture that brings designs to life. We ensure to provide the right textured appeal that creates a luxurious look ideal for branding. 
          </p>
        </div>

        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">2. Bold Lettering Perfect for Varsity & Sportswear</span>
          <p class="mt-2">
            Chenille digitizing is widely used for bold lettering that is perfect for sports logos. Our experts ensure every curve is digitized with higher accuracy and a defined stitch. 
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">3. Smooth Stitch Flow for Complex Patterns</span>
          <p class="mt-2">
            Our digitizers optimize each stitch to ensure flawless finishing without yarn breakages. As chenille digitizing requires a smooth stitch flow, we work on it to offer perfectly balanced designs.
          </p>
        </div>
        <div>
          <span class="text-lg font-semibold block mb-5 mt-3">4. Vibrant Colors That Pop on Every Surface</span>
          <p class="mt-2">
            Colors play a key role in any creative visual project, and the same goes for chenille digitizing. Our color layering techniques are designed to enhance your design and make it attractive in any fabric.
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
          <img src="{{asset('images/chenille-digi-testimonial1.webp')}}" loading="lazy" alt="Walter Mike" title="Walter Mike">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Walter Mike</h4>
          <p class="">
            “My search for the best chenille embroidery digitizing website ended with Embroidered Patches Maker. They are truly amazing for always responding on time. They satisfied all my requirements and provided fast solutions. I would definitely work with them again.”
          </p>    
          </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/chenille-digi-testimonial2.webp')}}" loading="lazy" alt="Sandra Dave" title="Sandra Dave">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Sandra Dave</h4>
          <p class="">
            “They never fail to impress me. I have been using their services for years and have never received poor-quality work. They put their hearts into the job, and the best part is their cheap pricing. With them, you won't have to pay high amounts, as they provide the most affordable chenille embroidery digitizing services in the USA.”
          </p>
           </div>
          </div>
        <div class="carousel-item">
          <img src="{{asset('images/chenille-digi-testimonial3.webp')}}" loading="lazy" alt="Sara Aronson" title="Sara Aronson">
          <div class="slide-content text-center">
          <h4 class="text-lg font-bold py-2">Sara Aronson</h4>
          <p class="">
            “No one else so far has delivered the high-standard work that their team provides. They met all the requirements and provided exceptional work with fast delivery. I really appreciate their 24/7 availability as it shows their dedication to customers.”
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
        Reach out to us to receive the best quality services from experts. Test us with any complicated design and expect to get quality solutions from top experts who have extensive experience in delivering exceptional work.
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
        src="{{ asset('images/chenille-cta.webp') }}" 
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