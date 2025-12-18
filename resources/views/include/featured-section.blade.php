<style>
  .border-gray-400 {
    --tw-border-opacity: 1;
    border-color: #50848d;
    box-shadow: 0px 2px 6px 1px grey;
  }

  .border-2 {
    border-width: 3px !important;
  }

  .slideInner py-6 {
    display: inline-block;
    overflow: hidden;
  }

  .zoom-image {
    transition: transform 0.3s ease-in-out;
    display: block;
    margin: 0 auto;
  }

  .slideInner:hover .zoom-image {
    transform: scale(1.1);
  }

  /*.card:hover {*/
  /*    transform: translateY(-10px);*/
  /*    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);*/
  /*}*/
</style>
<section class="featured">
  <div class="py-8 mx-10">
    <!-- Heading Text -->
    <div class="text-center">
      <H3 class="text-center text-2xl font-bold text-black"> <span class="text-black">Our Best Custom Patch Sample
          Collection</span></H3>
      <p class="lg:ml-[35px] lg:mr-[35px] text-center my-6 text-black">Check out some of our finest works on custom
        patches we delivered with client satisfaction.</p>
    </div>

    <div class="featuredSlider">
      <div class="slideInner py-6">
        <a class="spacing-class" href="{{route('jacket-patches')}}">
          <img class="zoom-image border-2 border-gray-400 rounded-lg p-2 mx-auto"
            src="{{ asset('images/jacket-featured.webp') }}" width="130" height="114" alt="Jacket Patches"
            title="Jacket Patches" loading="lazy">
          <h4 class="text-black font-bold text-xl text-center mt-4 mb-2">Jacket Patches</h4>
        </a>
      </div>

      <div class="slideInner py-6">
        <a class="spacing-class" href="{{route('logo-patches')}}">
          <img class="zoom-image border-2 border-gray-400 rounded-lg p-2 mx-auto"
            src="{{ asset('images/logo-featured.webp') }}" width="130" height="114"
            alt="Logo Patches" title="Logo Patches" loading="lazy">
          <h4 class="text-black font-bold text-xl text-center mt-4 mb-2">Logo Patches</h4>
        </a>
      </div>
      <div class="slideInner py-6">
        <a class="spacing-class" href="{{route('velcro-patches')}}">
          <img class="zoom-image border-2 border-gray-400 rounded-lg p-2 mx-auto"
            src="{{ asset('images/velcro-featured.webp') }}" width="130" height="114" alt="Velcro Patches"
            title="Velcro Patches" loading="lazy">
          <h4 class="text-black font-bold text-xl text-center mt-4 mb-2">Velcro Patches</h4>
        </a>
      </div>
      <div class="slideInner py-6">
        <a class="spacing-class" href="{{route('morale-patches')}}">
          <img class="zoom-image border-2 border-gray-400 rounded-lg p-2 mx-auto"
            src="{{ asset('images/morale-featured.webp') }}" width="130" height="114"
            alt="Morale Patches" title="Morale Patches" loading="lazy">
          <h4 class="text-black font-bold text-xl text-center mt-4 mb-2">Morale Patches</h4>
        </a>
      </div>
      <div class="slideInner py-6">
        <a class="spacing-class" href="{{route('police-patches')}}">
          <img class="zoom-image border-2 border-gray-400 rounded-lg p-2 mx-auto"
            src="{{ asset('images/police-featured.webp') }}" width="130" height="114" alt="Police Patches"
            title="Police Patches" loading="lazy">
          <h4 class="text-black font-bold text-xl text-center mt-4 mb-2">Police Patches</h4>
        </a>
      </div>
      <div class="slideInner py-6">
        <a class="spacing-class" href="{{route('custom-hat-patches')}}">
          <img class="zoom-image border-2 border-gray-400 rounded-lg p-2 mx-auto"
            src="{{ asset('images/feature-hat.webp') }}" width="130" height="114" alt="Hat Patches"
            title="Hat Patches" loading="lazy">
          <h4 class="text-black font-bold text-xl text-center mt-4 mb-2">Hat Patches</h4>
        </a>
      </div>
      <div class="slideInner py-6">
        <a class="spacing-class" href="{{ route('iron-patches') }}">
          <img class="zoom-image border-2 border-gray-400 rounded-lg p-2 mx-auto"
            src="{{ asset('images/feature-iron.webp') }}" width="130" height="114" alt="Iron Patches"
            title="Iron Patches" loading="lazy">
          <h4 class="text-black font-bold text-xl text-center mt-4 mb-2">Iron Patches</h4>
        </a>
      </div>
      <div class="slideInner py-6">
        <a class="spacing-class" href="{{route('soccer-patches')}}">
          <img class="zoom-image border-2 border-gray-400 rounded-lg p-2 mx-auto"
            src="{{ asset('images/soccer-featured.webp') }}" width="130" height="114"
            alt="Soccer Patches" title="Soccer Patches" loading="lazy">
          <h4 class="text-black font-bold text-xl text-center mt-4 mb-2">Soccer Patches</h4>
        </a>
      </div>
      <div class="slideInner py-6">
        <a class="spacing-class" href="{{route('motorcycle-patches')}}">
          <img class="zoom-image border-2 border-gray-400 rounded-lg p-2 mx-auto"
            src="{{ asset('images/motorcycle-featured.webp') }}" width="130" height="114" alt="Motorcycle Patches"
            title="Motorcycle Patches" loading="lazy">
          <h4 class="text-black font-bold text-xl text-center mt-4 mb-2">Motorcycle Patches</h4>
        </a>
      </div>
      <div class="slideInner py-6">
        <a class="spacing-class" href="{{route('military-patches')}}">
          <img class="zoom-image border-2 border-gray-400 rounded-lg p-2 mx-auto"
            src="{{ asset('images/feature-military.webp') }}" width="130" height="114" alt="Military Patches"
            title="Military Patches" loading="lazy">
          <h4 class="text-black font-bold text-xl text-center mt-4 mb-2">Military Patches</h4>
        </a>
      </div>
      <div class="slideInner py-6">
        <a class="spacing-class" href="{{route('name-patches')}}">
          <img class="zoom-image border-2 border-gray-400 rounded-lg p-2 mx-auto"
            src="{{ asset('images/feature-name.webp') }}" width="130" height="114" alt="Name Patches"
            title="Name Patches" loading="lazy">
          <h4 class="text-black font-bold text-xl text-center mt-4 mb-2">Name Patches</h4>
        </a>
      </div>
      <div class="slideInner py-6">
        <a class="spacing-class" href="{{route('fire-department-patches')}}">
          <img class="zoom-image border-2 border-gray-400 rounded-lg p-2 mx-auto"
            src="{{ asset('images/fire-featured.webp') }}" width="130" height="114"
            alt="Fire Department Patches" title="Fire Department Patches" loading="lazy">
          <h4 class="text-black font-bold text-xl text-center mt-4 mb-2">Fire Department Patches</h4>
        </a>
      </div>
      <div class="slideInner py-6">
        <a class="spacing-class" href="{{route('business-patches')}}">
          <img class="zoom-image border-2 border-gray-400 rounded-lg p-2 mx-auto"
            src="{{ asset('images/business-featured.webp') }}" width="130" height="114" alt="Business Patches"
            title="Business Patches" loading="lazy">
          <h4 class="text-black font-bold text-xl text-center mt-4 mb-2">Business Patches</h4>
        </a>
      </div>
      <div class="slideInner py-6">
        <a class="spacing-class" href="{{route('vector-art')}}">
          <img class="zoom-image border-2 border-gray-400 rounded-lg p-2 mx-auto"
            src="{{ asset('images/feature-printed.webp') }}" width="130" height="114"
            alt="Vector Art" title="Vector Art" loading="lazy">
          <h4 class="text-black font-bold text-xl text-center mt-4 mb-2">Vector Art</h4>
        </a>
      </div>
      <div class="slideInner py-6">
        <a class="spacing-class" href="{{ route('pvc-patches') }}">
          <img class="zoom-image border-2 border-gray-400 rounded-lg p-2 mx-auto"
            src="{{ asset('images/feature-pvc.webp') }}" width="130" height="114" alt="PVC Patches"
            title="PVC Patches" loading="lazy">
          <h4 class="text-black font-bold text-xl text-center mt-4 mb-2">PVC Patches</h4>
        </a>
      </div>
      <div class="slideInner py-6">
        <a class="spacing-class" href="{{ route('uniform-patches') }}">
          <img class="zoom-image border-2 border-gray-400 rounded-lg p-2 mx-auto"
            src="{{ asset('images/feature-uniform.webp') }}" width="130" height="114" alt="Uniform Patches"
            title="Uniform Patches" loading="lazy">
          <h4 class="text-black font-bold text-xl text-center mt-4 mb-2">Uniform Patches</h4>
        </a>
      </div>
    </div>
  </div>
</section>