<style>
  .footer-shadow {
    box-shadow: 0 5px 10px 5px rgba(0, 0, 0, .188);
    background: black;
    color: white;
    border-top: 2px solid white;
  }
.f-bottom{
    border-top: 2px solid white;
}
  @media (min-width: 768px) {
    .md\:inline-block {
      display: inline-block;
    }
  }

  @media (min-width: 768px) {
    .md\:text-left {
      text-align: left !important;
    }

    .md\:mx-0 {
      margin-left: 0 !important;
      margin-right: 0 !important;
    }
  }

  @media (min-width: 768px) {
    .md\:justify-start {
      justify-content: flex-start !important;
    }
  }

  @media (min-width: 1024px) {
    .lg\:px-0 {
      padding-left: 0px !important;
      padding-right: 0px !important;
    }

    .lg\:mx-0 {
      margin-left: 0 !important;
      margin-right: 0 !important;
    }
  }

  .bg-calc {
    background: #f3f3f3;
  }

  .sidebar-contact input,
  .sidebar-contact select,
  .sidebar-contact textarea {
    font-size: 100% !important;
    line-height: 1.5rem;
    padding: 0 !important;
  }

  .sidebar-contact .iti input,
  .sidebar-contact .iti input[type="text"],
  .sidebar-contact .iti input[type="tel"] {
    padding-left: 90px !important;
  }

  @media (max-width: 767px) {

    .sidebar-contact input,
    .sidebar-contact select,
    .sidebar-contact textarea {
      font-size: 79% !important;
    }
  }
</style>
<footer class="footer-shadow items-center justify-center text-sm ">
  <div class="lg:ml-8 md:px-8 lg:px-10 pt-10">
    <div class="grid grid-cols-1 gap-8 md:grid-cols-3 lg:grid-cols-4">
      <div class="check22">
        <h4 class="mb-4 flex font-bold text-white text-xl justify-center md:justify-start">
          Services
        </h4>

        <p class="mb-2"><a href="{{route('iron-patches')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Iron On Patches</a></p>
        <p class="mb-2"><a href="{{route('custom-hat-patches')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Hat Patches</a></p>
        <p class="mb-2"><a href="{{route('pvc-patches')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>PVC Patches</a></p>
        <p class="mb-2"><a href="{{route('military-patches')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Military Patches</a></p>
        <p class="mb-2"><a href="{{route('uniform-patches')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Uniform Patches</a></p>
        <p class="mb-2"><a href="{{route('name-patches')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Name Patches</a></p>
        <p class="mb-2"><a href="{{route('jacket-patches')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Jacket Patches</a></p>
        <p class="mb-2"><a href="{{route('logo-patches')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Logo Patches</a></p>
        <p class="mb-2"><a href="{{route('velcro-patches')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Velcro Patches</a></p>
      </div>

      <div class="check1">
        <h4 class="mb-4 flex font-bold text-white text-xl justify-center md:justify-start">
          More Services
        </h4>

        <p class="mb-2"><a href="{{route('morale-patches')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Morale Patches</a></p>
        <p class="mb-2"><a href="{{route('police-patches')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Police Patches</a></p>
        <p class="mb-2"><a href="{{route('soccer-patches')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Soccer Patches</a></p>
        <p class="mb-2"><a href="{{route('motorcycle-patches')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Motorcycle Patches</a></p>
        <p class="mb-2"><a href="{{route('fire-department-patches')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Fire Department Patches</a></p>
        <p class="mb-2"><a href="{{route('business-patches')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Business Patches</a></p>
        <p class="mb-2"><a href="{{route('vector-art')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Vector Art</a></p>
      </div>
      <div class="check22">
        <h4 class="mb-4 flex font-bold text-white text-xl justify-center md:justify-start">
          Labels
        </h4>

        <p class="mb-2"><a href="{{route('clothing-labels')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Clothing Labels</a></p>
        <p class="mb-2"><a href="{{route('woven-labels')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Woven Labels</a></p>
        <p class="mb-2"><a href="{{route('woven-cotton-labels')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Woven Cotton Labels</a></p>
        <p class="mb-2"><a href="{{route('satin-woven-labels')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Satin Woven Labels</a></p>
        <p class="mb-2"><a href="{{route('printed-satin-labels')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Printed Satin Labels</a></p>
        <p class="mb-2"><a href="{{route('screen-printed-labels')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Screen Printed Labels</a></p>
        <p class="mb-2"><a href="{{route('cotton-labels')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Cotton Labels</a></p>
        <p class="mb-2"><a href="{{route('dye-sublimation-labels')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Dye Sublimation Labels</a></p>
        <p class="mb-2"><a href="{{route('tyvek-labels')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Tyvek Labels</a></p>
      </div>

      <div class="check1">
        <h4 class="mb-4 flex font-bold text-white text-xl justify-center md:justify-start">
          More Labels
        </h4>

        <p class="mb-2"><a href="{{route('tpu-labels')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>TPU Labels</a></p>
        <p class="mb-2"><a href="{{route('heat-transfer-labels')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Heat Transfer Labels</a></p>
        <p class="mb-2"><a href="{{route('woven-ribbon')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Woven Ribbon</a></p>
        <p class="mb-2"><a href="{{route('stock-woven-labels')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Stock Woven Labels</a></p>
        <p class="mb-2"><a href="{{route('raised-silicone-labels')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Raised Silicone Labels</a></p>

      </div>

    </div>
  </div>

  <div class="lg:ml-8 md:px-8 lg:px-10 pt-10">
    <div class="grid grid-cols-1 gap-8 md:grid-cols-3 lg:grid-cols-4 lg:mt-0 mt-3">
      <div class="flex flex-col text-center md:text-left justify-center md:justify-start">
        <div class="check">
          <h4 class="mb-4 flex font-bold text-white text-xl justify-center md:justify-start">
            Quick Links
          </h4>

          <p class="mb-2">
            <a href="{{ route('about-us') }}"
              class="hover:text-red-500 flex flex-row items-center gap-1.5 justify-center md:justify-start justify-center md:justify-start">
              <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
                xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
              </svg>
              About Us
            </a>
          </p>
          <p class="mb-2">
            <a href="{{ route('samples') }}"
              class="hover:text-red-500 flex flex-row items-center gap-1.5 justify-center md:justify-start">
              <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
                xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
              </svg>
              Samples
            </a>
          </p>
          <p class="mb-2">
            <a href="{{route('reviews')}}"
              class="hover:text-red-500 flex flex-row items-center gap-1.5 justify-center md:justify-start">
              <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
                xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
              </svg>
              Reviews
            </a>
          </p>
          <p class="mb-2">
            <a href="{{ route('contact-us') }}"
              class="hover:text-red-500 flex flex-row items-center gap-1.5 justify-center md:justify-start">
              <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
                xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
              </svg>
              Contact Us
            </a>
          </p>
          <!--<p class="mb-2">-->
          <!--  <a href="{{ route('blogs') }}"  class="hover:text-red-500 flex flex-row items-center gap-1.5 justify-center md:justify-start">-->
          <!--    <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512" xmlns="http://www.w3.org/2000/svg">-->
          <!--    <path d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z"/></svg>-->
          <!--    Blogs-->
          <!--  </a>-->
          <!--</p>-->
          <p class="mb-2">
            <a href="{{route('get-quote')}}"
              class="hover:text-red-500 flex flex-row items-center gap-1.5 justify-center md:justify-start">
              <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
                xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
              </svg>
              Get A Free Quote
            </a>
          </p>
          <p class="mb-2">
            <a href="{{ route('sitemap') }}"
              class="hover:text-red-500 flex flex-row items-center gap-1.5 justify-center md:justify-start">
              <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
                xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
              </svg>
              Sitemap
            </a>
          </p>
          <!--<p class="mb-2">-->
          <!--  <a href="{{ route('order-cancellation') }}"-->
          <!--    class="hover:text-red-500 flex flex-row items-center gap-1.5 justify-center md:justify-start">-->
          <!--    <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"-->
          <!--      xmlns="http://www.w3.org/2000/svg">-->
          <!--      <path-->
          <!--        d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />-->
          <!--    </svg>-->
          <!--    Order Cancellation-->
          <!--  </a>-->
          <!--</p>-->
        </div>



      </div>
      <div class="check22">
        <h4 class="mb-4 flex font-bold text-white text-xl justify-center md:justify-start">
          Digitizing
        </h4>

        <p class="mb-2"><a href="{{route('logo-digitizing')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Logo Digitizing</a></p>
        <p class="mb-2"><a href="{{route('cap-digitizing')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Cap Digitizing</a></p>
        <p class="mb-2"><a href="{{route('puff-digitizing')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>3D Puff Digitizing</a></p>
        <p class="mb-2"><a href="{{route('chenille-digitizing')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Chenille Digitizing</a></p>
        <p class="mb-2"><a href="{{route('applique-digitizing')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Applique Digitizing</a></p>
        <p class="mb-2"><a href="{{route('jacket-back-digitizing')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Jacket Back Digitizing</a></p>
        <p class="mb-2"><a href="{{route('vector-artwork-conversion')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Vector Artwork Conversion</a></p>
        <p class="mb-2"><a href="{{route('tshirt-embroidery-digitizing')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>T-Shirt Embroidery Digitizing</a></p>
        <p class="mb-2"><a href="{{route('sleeve-digitizing')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Sleeve Digitizing</a></p>
      </div>

      <div class="check1">
        <h4 class="mb-4 flex font-bold text-white text-xl justify-center md:justify-start">
          Hang Tags
        </h4>

        <p class="mb-2"><a href="{{route('cardstock-hang-tags')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Cardstock Hang Tags</a></p>
        <p class="mb-2"><a href="{{route('exclusive-hang-tags')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Exclusive Hang Tags</a></p>
        <p class="mb-2"><a href="{{route('hang-tag-string')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Hang Tag String</a></p>
      </div>
      <div class="check22">
        <h4 class="mb-4 flex font-bold text-white text-xl justify-center md:justify-start">
          Pins
        </h4>

        <p class="mb-2"><a href="{{route('hard-enamel-pins')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Hard Enamel Pins</a></p>
        <p class="mb-2"><a href="{{route('soft-enamel-pins')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Soft Enamel Pins</a></p>
        <p class="mb-2"><a href="{{route('die-struck-pins')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Die Struck Pins</a></p>
        <p class="mb-2"><a href="{{route('printed-metal-pins')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Printed Metal Pins</a></p>
        <p class="mb-2"><a href="{{route('safety-pins')}}"
            class="hover:text-red-500 flex items-center gap-1.5 justify-center md:justify-start">
            <svg class="hidden md:inline-block" fill="white" width="20px" height="20px" viewBox="-128 0 512 512"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z" />
            </svg>Safety Pins</a></p>

      </div>

    </div>
  </div>

  <div class="lg:ml-8 md:px-8 lg:px-12 pb-6 pt-10">
    <div class="grid grid-cols-1 gap-8 md:grid-cols-3 lg:grid-cols-4">
      <!-- Products section -->
      <div class="">
        <div class="mb-2 flex items-center  text-lg font-bold text-white md:justify-start justify-center">
          <div class="">
            <a href="{{ url('/') }}">
              <img src="{{ asset('images/embroidered-patches-maker-logo.webp') }}" alt="Embroidered Patches Maker Logo" loading="lazy" width="250" height="200"
                title="Embroidered Patches Maker Logo" class="">
            </a>
          </div>
        </div>
        <p class="text-center px-5 lg:px-0 md:text-left">
        Embroidered Patches Maker provides custom solutions for patches, embroidery digitizing, labels, hang tags, and pins to support branding, apparel, and merchandise needs.
        </p>

        <div class="py-3 flex items-center my-2 gap-2 text-white md:justify-start justify-center">
          <a class="p-1 rounded-full border border-black hover_color"
            href="https://www.facebook.com/embroideredpatchesmaker/" target="_blank" aria-label="Facebook">
            <a class="p-1 rounded-full border border-black hover_color"
              href="https://www.facebook.com/embroideredpatchesmaker/" target="_blank" aria-label="Facebook">
              <svg class="h-5" id="Layer_1" version="1.1" viewBox="0 0 56.693 56.693"
                xmlns="http://www.w3.org/2000/svg">
                <path fill="white" d="M40.43,21.739h-7.645v-5.014c0-1.883,1.248-2.322,2.127-2.322c0.877,0,5.395,0,5.395,0V6.125l-7.43-0.029  
            c-8.248,0-10.125,6.174-10.125,10.125v5.518h-4.77v8.53h4.77c0,10.947,0,24.137,0,24.137h10.033c0,0,0-13.32,0-24.137h6.77  
            L40.43,21.739z" />
              </svg>
            </a>
            <a class="p-1 rounded-full border border-black hover_color"
              href="https://www.pinterest.com/embroideredpatchesmaker/" target="_blank" aria-label="Pinterest">
              <svg class="h-5" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                <path fill="white" d="M255.998,0.001c-141.384,0 -255.998,114.617 -255.998,255.998c0,108.456 67.475,201.171 162.707,238.471
          c-2.24,-20.255 -4.261,-51.405 0.889,-73.518c4.65,-19.978 30.018,-127.248 30.018,-127.248c0,0 -7.659,-15.334 -7.659,-38.008
          c0,-35.596 20.632,-62.171 46.323,-62.171c21.839,0 32.391,16.399 32.391,36.061c0,21.966 -13.984,54.803 -21.203,85.235
          c-6.03,25.482 12.779,46.261 37.909,46.261c45.503,0 80.477,-47.976 80.477,-117.229c0,-61.293 -44.045,-104.149 -106.932,-104.149
          c-72.841,0 -115.597,54.634 -115.597,111.095c0,22.004 8.475,45.596 19.052,58.421c2.09,2.535 2.398,4.758 1.776,7.343
          c-1.945,8.087 -6.262,25.474 -7.111,29.032c-1.117,4.686 -3.711,5.681 -8.561,3.424c-31.974,-14.884 -51.963,-61.627
          -51.963,-99.174c0,-80.755 58.672,-154.915 169.148,-154.915c88.806,0 157.821,63.279 157.821,147.85
          c0,88.229 -55.629,159.232 -132.842,159.232c-25.94,0 -50.328,-13.476 -58.674,-29.394c0,0 -12.838,48.878 -15.95,60.856
          c-5.782,22.237 -21.382,50.109 -31.818,67.11c23.955,7.417 49.409,11.416 75.797,11.416c141.389,0 256.003,-114.612
          256.003,-256.001c0,-141.381 -114.614,-255.998 -256.003,-255.998Z" />
              </svg>
            </a>
            <a class="p-1 rounded-full border-black border hover_color"
              href="https://www.instagram.com/embroideredpatchesmaker/" target="_blank" aria-label="Instagram">
              <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path fill="white" fill-rule="evenodd"
                  d="M3 8a5 5 0 0 1 5-5h8a5 5 0 0 1 5 5v8a5 5 0 0 1-5 5H8a5 5 0 0 1-5-5V8Zm5-3a3 3 0 0 0-3 3v8a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3H8Zm7.597 2.214a1 1 0 0 1 1-1h.01a1 1 0 1 1 0 2h-.01a1 1 0 0 1-1-1ZM12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6Zm-5 3a5 5 0 1 1 10 0 5 5 0 0 1-10 0Z"
                  clip-rule="evenodd" />
              </svg>
            </a>

        </div>
      </div>
      <!-- Contact section -->


      <div class="flex flex-col text-center md:text-left justify-center md:justify-start">
        <h4 class="mb-2 font-normal text-white text-2xl">
          Excellent
        </h4>

        <img src="{{ asset('images/Featured-Images/star-rating.svg') }}" alt="Excellent" loading="lazy"
          title="Excellent" width="200" height="37" class="md:mx-0 lg:mx-0 mx-auto">

        <p class="mb-1 pt-3 font-normal text-white text-base text-center md:text-left">
          TrustScore <strong class="ml-2">4.9</strong>
        </p>

        <p class="mb-1 py-1 font-normal text-white text-base text-center md:text-left">
          Reviews <strong class="ml-2">10,000+</strong>
        </p>

        <div class="flex justify-center md:justify-start items-center mt-2">
          <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 172 172" fill="#00b67a">
            <path
              d="M89.27158,18.58317l19.6295,44.032l47.93783,5.06325c3.08525,0.32608 4.32508,4.1495 2.021,6.22425l-35.80825,32.26792l10.00108,47.16025c0.645,3.03508 -2.60867,5.3965 -5.29617,3.8485l-41.75658,-24.09075l-41.75658,24.08717c-2.6875,1.548 -5.93758,-0.81342 -5.29617,-3.8485l10.00108,-47.16025l-35.80825,-32.26792c-2.30408,-2.07475 -1.06067,-5.89817 2.021,-6.22425l47.93783,-5.06325l19.6295,-44.032c1.26133,-2.83083 5.28183,-2.83083 6.54317,0.00358z" />
          </svg>
          <span class="ml-2 font-semibold text-white">Trustpilot</span>
        </div>

        <p class="flex justify-center md:justify-start items-center py-1 mt-2 gap-3">
          <img src="{{ asset('images/Featured-Images/official-licensed-products.webp') }}" alt="Official Licensed"
            loading="lazy" width="51" height="37" title="Official Licensed">
          <img src="{{ asset('images/Featured-Images/authorize-net.webp') }}" alt="Authorize" loading="lazy"
            title="Authorize" width="71" height="57">
        </p>
      </div>

      <div>
        <h4 class="mb-2 font-bold text-white text-xl text-center md:text-left">Get In Touch</h4>

        <a href="https://api.whatsapp.com/send?phone=12243385225" target="_blank"
          class="flex items-center text-white text-sm hover:text-red-500 py-1 mt-2 justify-center md:justify-start">
          <i class="fab fa-whatsapp mr-3"></i>
          +1 224-338-5225
        </a>
        <a href="tel:+17867723266" target="_blank"
          class="flex items-center text-white text-sm hover:text-red-500 py-1 mt-1 justify-center md:justify-start">
          <i class="fas fa-phone-alt mr-3"></i>
          +1 786-772-3266
        </a>

        <div class="flex items-center text-white text-sm hover:text-red-500 py-1 justify-center md:justify-start">
          <i class="fas fa-envelope mr-3"></i>
          <a href="mailto:info@embroideredpatchesmaker.com" class="">info@embroideredpatchesmaker.com</a>
        </div>

        <h4 class="mb-4 mt-5 font-bold text-white text-xl text-center md:text-left">Safe & Secure Checkout</h4>

        <p class="flex justify-center md:justify-start items-center">
          <img src="{{ asset('images/Featured-Images/visa.svg') }}" alt="Safe & Secure" loading="lazy"
            title="Safe & Secure" width="289" height="29">
        </p>
      </div>

      <div class="hidden lg:block md:block">
        <img src="{{asset('images/emb-3d-patch.webp')}}" class="" alt="footer" title="footer" width="229" height="224"
          loading="eager">
      </div>

    </div>
  </div>
  <!--Copyright section-->

  <div class="f-bottom p-3 block grid grid-cols-1 lg:grid-cols-2 text-center text-sm px-8" style="background: var(--color-primary);">
    <div>
      <p class="">© 2025 - Embroidered Patches Maker. All Rights Reserved.
      </p>
    </div>
    <ul class="flex flex-col sm:flex-row justify-end divide-x-0 text-center sm:divide-x mt-5 lg:mt-0">
      <li>
        <a href="{{ route('privacy-policy') }}" class="inline-block px-3 text-white hover:text-red-500">
          Privacy Policy
        </a>
      </li>
      <li>
        <a href="{{ route('terms-and-condition') }}" class="inline-block px-3 text-white hover:text-red-500">
          Terms & Conditions
        </a>
      </li>
      <li>
        <a href="{{ route('order-cancellation') }}" class="inline-block px-3 text-white hover:text-red-500">
          Order Cancellation
        </a>
      </li>
      <li>
        <a href="{{ route('refund') }}" class="inline-block px-3 text-white hover:text-red-500">
          Refund Policy
        </a>
      </li>
    </ul>
  </div>
  {{-- Whatsapp icon --}}
  <div class="fixed bottom-4 left-4 z-20 cursor-pointer ">
    <div class="h-12 w-12 bg-green-500 shadow-xl rounded-full">
      <a href="https://wa.me/+12243385225" target="_blank"
        class="absolute bottom-[4px] left-[4px]  rounded-full cursor-pointer" aria-label="Whatsapp">
        <svg width="40px" height="40px" viewBox="0 0 1219.547 1225.016">
          <path fill="#E0E0E0"
            d="M1041.858 178.02C927.206 63.289 774.753.07 612.325 0 277.617 0 5.232 272.298 5.098 606.991c-.039 106.986 27.915 211.42 81.048 303.476L0 1225.016l321.898-84.406c88.689 48.368 188.547 73.855 290.166 73.896h.258.003c334.654 0 607.08-272.346 607.222-607.023.056-162.208-63.052-314.724-177.689-429.463zm-429.533 933.963h-.197c-90.578-.048-179.402-24.366-256.878-70.339l-18.438-10.93-191.021 50.083 51-186.176-12.013-19.087c-50.525-80.336-77.198-173.175-77.16-268.504.111-278.186 226.507-504.503 504.898-504.503 134.812.056 261.519 52.604 356.814 147.965 95.289 95.36 147.728 222.128 147.688 356.948-.118 278.195-226.522 504.543-504.693 504.543z">
          </path>
          <linearGradient id="htwaicona-chat" gradientUnits="userSpaceOnUse" x1="609.77" y1="1190.114" x2="609.77"
            y2="21.084">
            <stop id="s3_1_offset_1" offset="0" stop-color="#25D366"></stop>
            <stop id="s3_1_offset_2" offset="1" stop-color="#25D366"></stop>
          </linearGradient>
          <path fill="url(#htwaicona-chat)"
            d="M27.875 1190.114l82.211-300.18c-50.719-87.852-77.391-187.523-77.359-289.602.133-319.398 260.078-579.25 579.469-579.25 155.016.07 300.508 60.398 409.898 169.891 109.414 109.492 169.633 255.031 169.57 409.812-.133 319.406-260.094 579.281-579.445 579.281-.023 0 .016 0 0 0h-.258c-96.977-.031-192.266-24.375-276.898-70.5l-307.188 80.548z">
          </path>
          <image overflow="visible" opacity=".08" width="682" height="639" transform="translate(270.984 291.372)">
          </image>
          <path fill-rule="evenodd" clip-rule="evenodd" fill="#FFF"
            d="M462.273 349.294c-11.234-24.977-23.062-25.477-33.75-25.914-8.742-.375-18.75-.352-28.742-.352-10 0-26.25 3.758-39.992 18.766-13.75 15.008-52.5 51.289-52.5 125.078 0 73.797 53.75 145.102 61.242 155.117 7.5 10 103.758 166.266 256.203 226.383 126.695 49.961 152.477 40.023 179.977 37.523s88.734-36.273 101.234-71.297c12.5-35.016 12.5-65.031 8.75-71.305-3.75-6.25-13.75-10-28.75-17.5s-88.734-43.789-102.484-48.789-23.75-7.5-33.75 7.516c-10 15-38.727 48.773-47.477 58.773-8.75 10.023-17.5 11.273-32.5 3.773-15-7.523-63.305-23.344-120.609-74.438-44.586-39.75-74.688-88.844-83.438-103.859-8.75-15-.938-23.125 6.586-30.602 6.734-6.719 15-17.508 22.5-26.266 7.484-8.758 9.984-15.008 14.984-25.008 5-10.016 2.5-18.773-1.25-26.273s-32.898-81.67-46.234-111.326z">
          </path>
          <path fill="#FFF"
            d="M1036.898 176.091C923.562 62.677 772.859.185 612.297.114 281.43.114 12.172 269.286 12.039 600.137 12 705.896 39.633 809.13 92.156 900.13L7 1211.067l318.203-83.438c87.672 47.812 186.383 73.008 286.836 73.047h.255.003c330.812 0 600.109-269.219 600.25-600.055.055-160.343-62.328-311.108-175.649-424.53zm-424.601 923.242h-.195c-89.539-.047-177.344-24.086-253.93-69.531l-18.227-10.805-188.828 49.508 50.414-184.039-11.875-18.867c-49.945-79.414-76.312-171.188-76.273-265.422.109-274.992 223.906-498.711 499.102-498.711 133.266.055 258.516 52 352.719 146.266 94.195 94.266 146.031 219.578 145.992 352.852-.118 274.999-223.923 498.749-498.899 498.749z">
          </path>
        </svg>
      </a>
    </div>
  </div>
  <div class="sidebar-contact lg:px-0 px-5 mx-5">
    <div class="toggle-btn">Get a Quote</div>
    <div class="form-styling bg-calc w-full px-5 py-4">
      <div class="contact">
        @if (session('success'))
        <div id="success-alert"
          class="alert alert-success text-center text-green-800 border bg-green-100 py-2 px-2 font-bold">
          {{ session('success') }}
        </div>
        @endif
        <form id="order_form2" class="text-sm" action="{{ route('order') }}" method="POST"
          enctype="multipart/form-data">
          @csrf
          <div class="mb-4 text-center">
            <span class=" text-lg font-semibold text-red-600">Get Free Quote</span>
          </div>
          <!-- Width and Height Fields -->
          <div class="grid grid-cols-2 md:grid-cols-2 gap-4">
            <div class="flex flex-row gap-4 text-sm">
              <!-- Width -->
              <div class="form-border flex items-center border bg-white rounded-l-md p-2">
                <input type="number"
                  class="w-full border-none focus:border-none focus:ring-0 text-gray-500 focus:outline-none"
                  name="width" placeholder="Width in inch">
                <span class="text-red-600">
                  <i class="fa-solid fa-text-width"></i>
                </span>
              </div>
              <!-- Height -->
              <div class="form-border flex items-center border bg-white rounded-l-md p-2">
                <input type="number"
                  class="w-full border-none focus:border-none focus:ring-0 text-gray-500 focus:outline-none"
                  name="height" placeholder="Height in inch">
                <span class="text-red-600">
                  <i class="fa-solid fa-text-height"></i>
                </span>
              </div>
            </div>

            <div class="form-border text-sm flex items-center border bg-white rounded-l-md p-2 ">
              <select name="patch_type" id="service"
                class="w-full border-none focus:border-none focus:ring-0 focus:outline-none text-gray-500"
                aria-label="Service" required>
                <option value="">Patch Type</option>
                <option value="Business Patches">Business Patches</option>
                <option value="Iron Patches">Iron Patches</option>
                <option value="Hat Patches">Hat Patches</option>
                <option value="PVC Patches">PVC Patches</option>
                <option value="Vector Art">Vector Art</option>
                <option value="Soccer Patches">Soccer Patches</option>
                <option value="Motorcycle Patches">Motorcycle Patches</option>
                <option value="Morale Patches">Morale Patches</option>
                <option value="Military Patches">Military Patches</option>
                <option value="Velcro Patches">Velcro Patches</option>
                <option value="Jacket Patches">Jacket Patches</option>
                <option value="Police Patches">Police Patches</option>
                <option value="Fire Department Patches">Fire Department Patches</option>
                <option value="Uniform Patches">Uniform Patches</option>
                <option value="Name Patches">Name Patches</option>
                <option value="Logo Patches">Logo Patches</option>
                <option value="Other Type">Other Type</option>
              </select>
              <span class="text-red-600">
                <i class="fa-solid fa-tools"></i>
              </span>
            </div>

            <!-- Type -->
            <div class="form-border flex items-center border bg-white rounded-l-md p-2">
              <select name="backing" id="type"
                class="w-full border-none text-gray-500 focus:border-none focus:ring-0 focus:outline-none"
                aria-label="Type" required>
                <option value="">Backing Type</option>
                <option value="Heat Seal">Heat Seal</option>
                <option value="Non-Woven">Non-Woven</option>
                <option value="Velcro Hook & Loop">Velcro Hook & Loop</option>
                <option value="Plastic">Plastic</option>
                <option value="Sew On">Sew On</option>
                <option value="Peel & Stick">Peel & Stick</option>
              </select>
              <span class="text-red-600">
                <i class="fa-solid fa-tape"></i>
              </span>
            </div>

            <!-- Quantity -->
            <div class="form-border flex items-center border bg-white rounded-l-md p-2">
              <select name="border_type" id="type"
                class="w-full border-none focus:border-none text-gray-500 focus:ring-0 focus:outline-none"
                aria-label="Type" required>
                <option value="">Border Type</option>
                <option value="Merrow">Merrow</option>
                <option value="Satin">Satin</option>
                <option value="Laser Cut">Laser Cut</option>
              </select>
              <span class="text-red-600">
                <i class="fa-solid fa-tape"></i>
              </span>
            </div>
          </div>

          <!-- Remaining fields -->
          <div class="grid grid-cols-2 md:grid-cols-2 gap-4 mt-4">
            <!-- Quantity -->
            <div class="form-border flex items-center border bg-white rounded-l-md p-2 text-gray-500 ">
              <input type="text" class="w-full border-none focus:border-none focus:ring-0 focus:outline-none"
                id="quantity" name="quantity" placeholder="Quantity">
              <span class="text-red-600">
                <i class="fa-solid fa-stopwatch-20"></i>
              </span>
            </div>

            <!-- Full Name -->
            <div class="form-border flex items-center border bg-white rounded-l-md p-2 text-gray-500">
              <input type="text" class="w-full border-none focus:border-none focus:ring-0 focus:outline-none" id="name"
                name="name" placeholder="Full Name" required>
              <span class="text-red-600">
                <i class="fa-solid fa-user"></i>
              </span>
            </div>
          </div>

          <!-- Full Name and Email -->
          <div class="grid grid-cols-2 md:grid-cols-2 gap-4 mt-4">
            <!-- Email -->
            <div class="form-border flex items-center border bg-white rounded-l-md p-2 text-gray-500">
              <input type="email" class="w-full border-none focus:border-none focus:ring-0  focus:outline-none"
                id="email" name="email" placeholder="Your Email" required>
              <span class="text-red-600">
                <i class="fa-solid fa-envelope"></i>
              </span>
            </div>

            <!-- Phone Number -->
            <div class="form-border flex bg-white items-center border rounded-l-md p-2">
              <input type="number"
                class="w-full border-none focus:border-none text-gray-500 focus:ring-0 focus:outline-none" id="phoneNo"
                name="phone" placeholder="Phone Number" value="" required>
            </div>
            <div class=""></div>
            <div>
              <div id="valid-msgs" class="hidden font-bold text-black flex items-center">
                <span class="text-primary-one text-xl">
                  <svg class="h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="48px" height="48px">
                    <path fill="#c8e6c9"
                      d="M44,24c0,11.045-8.955,20-20,20S4,35.045,4,24S12.955,4,24,4S44,12.955,44,24z" />
                    <path fill="#4caf50"
                      d="M34.586,14.586l-13.57,13.586l-5.602-5.586l-2.828,2.828l8.434,8.414l16.395-16.414L34.586,14.586z" />
                  </svg>
                </span>
                <span class="">
                  Valid Number
                </span>
              </div>
              <p id="error-msgs" class="hidden text-red-500"></p>
            </div>
            @error('phone')
            <span class="text-red-500">{{ $message }}</span>
            @enderror
            <input type="hidden" name="phone" id="phoneNo2" />
          </div>

          @if(session('error'))
          <div class="mx-auto lg:mx-8 ">
            <p class="text-red-500 text-base">{{ session('error') }}</p>
          </div>
          @endif
          <div class="w-full mt-3">
            <!-- Google Recaptcha -->
            <div class="g-recaptcha" data-sitekey={{config('services.recaptcha.key')}}></div>
          </div>
          <!-- Submit Button -->
          <button type="submit" class="text-white px-8 bg-[#d52b1e] p-2 text-sm mt-4">Submit</button>

        </form>
      </div>
    </div>
  </div>


</footer>