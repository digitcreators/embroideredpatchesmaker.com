
 
 <!-- Top bar -->
 <!-- Top bar -->
 <div class=" bg-primary-one lg:px-16">
    <div class="container flex flex-col md:flex-row text-center mx-auto md:flex-row md:justify-between py-3 px-8">
        <div class= "space-x-3 text-sm font-semibold" >
            <div class="flex  flex-col  md:flex-row md:space-x-2">
            <div>
            <a href="tel:+971555947610">(WHATSAPP)<i class="fa fa-whatsapp mx-2"></i>+971555947610</a>
            </div>
        <div>
            <a href="mailto:info@ksawritingservice.com"><i class="fa fa-envelope-o mr-1"></i>info@ksawritingservice.com</a>
        </div>
    </div>
        </div>
        <div class="space-x-3 font-semibold text-sm">
            <a href="https://api.whatsapp.com/send?phone=971555947610&amp;"><i class="fa fa-whatsapp"></i></a>
            <a href="https://www.facebook.com/KSA-Writing-Service-105271680919239/"><i class="fa fa-facebook"></i></a>
            <a href="https://twitter.com/KsaWriting"><i class="fa fa-twitter"></i></a>
            <a href="https://www.instagram.com/ksawritingservice/"><i class="fa fa-instagram"></i></a>
        </div>
    </div>
</div>
 <!-- Header -->
 <div class="w-full text-gray-700 dark-mode:text-gray-200 dark-mode:bg-gray-800 shadow-lg lg:px-20">
    <div x-data="{ open: false }"
        class="flex flex-col max-w-screen-xl px-2 mx-auto lg:items-center lg:justify-between lg:flex-row ">
        <div class="flex flex-row items-center justify-between">
            <a class="flex items-center py-4 px-2" href="{{route('home')}}" >
                <img src="{{ asset('imgs/Logo-03.png')}}" alt="Logo" class="h-12 mt-3">
            </a>
            <button class="lg:hidden rounded-lg focus:outline-none focus:shadow-outline" @click="open = !open">
                <svg fill="currentColor" viewBox="0 0 20 20" class="w-6 h-6">
                    <path x-show="!open" fill-rule="evenodd"
                        d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM9 15a1 1 0 011-1h6a1 1 0 110 2h-6a1 1 0 01-1-1z"
                        clip-rule="evenodd"></path>
                    <path x-show="open" fill-rule="evenodd"
                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                        clip-rule="evenodd" style="display: none;"></path>
                </svg>
            </button>
        </div>
        <nav :class="{'flex': open, 'hidden': !open}"
            class="flex-col flex-grow pb-4 lg:pb-0 hidden lg:flex lg:justify-end lg:flex-row">

            <a href="{{route('home')}}" class="block font-semibold text-[#120d27] py-2 px-4 hover:text-primary-one">Home</a>

            <a href="{{route('about-us')}}" class="block font-semibold text-[#120d27] py-2 px-4 hover:text-primary-one">About Us</a>
            <ul class="lg:flex toggleable hidden md:block">
                <li class=" group dropdown mt-[0.5rem] text-black hover:text-primary-one cursor-pointer font-semibold text-base tracking-wide">
                    <a href="" class="md:mx-2 lg:mx-0 xl:mx-2" for="toggle-one">Services</a>
                    <div class=" group-hover:block dropdown-menu hidden">
                        <div role="toggle"
                            class="toggle-input group-hover:block hidden hover:text-white mega-menu z-10 sm:mb-0 bg-primary-one mt-[3rem] ">
                            <div class="w-full flex flex-wrap justify-between my-5">
                                <div class="flex flex-row font-normal uppercase">
                                    {{-- @if(!empty($services))
                                    @for ($i=0; $i<5; $i++)


                                    <ul class="w-full mx-2 xl:pt-2 ">
                                    @for ($x=0; $x<=3; $x++)

                                    <li class="py-1">
                                        <a href="" class="block p-2 text-sm text-black"> {{ $services[$x]->name }} </a>
                                    </li>

                                    @endfor
                                </ul>
                                @endfor
                                @endif --}}

                                {{-- **** --}}

                                {{-- @for($i = 1; $i<=10; $i++) --}}
                                {{-- @if($i == 4) --}}
                                  {{-- skip 4 then continue --}}
                                  {{-- @continue --}}
                                {{-- @endif --}}
                                {{-- @if($i == 7) --}}
                                {{-- loop escape after 7--}}
                                  {{-- @break --}}
                                {{-- @endif --}}
                                {{-- {{$i}} --}}
                              {{-- @endfor --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
            </ul>
            @if (!empty($services))
            <div @click.away="open = false" class="block md:hidden relative" x-data="{ open: false }">
                <button @click="open = !open" class="block font-semibold py-2 px-4 hover:text-primary-one text-[#120d27]">
                    <span>Services</span>
                    <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open, 'rotate-0': !open}" class="inline w-4 h-4 transition-transform duration-200 transform rotate-0">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </button>
                <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 w-full mt-2 md:mt-4 origin-top-right rounded-md shadow-lg md:w-48 z-50 hidden " :class="{'hidden': !open}" style="display: none;">
                    <div class="px-2 py-2 bg-primary-one rounded-md shadow">
                        @foreach ($services as $service)
                            <a class="block px-4 py-2 mt-2 text-sm text-white font-semibold bg-transparent rounded-lg md:mt-0 hover:text-gray-200 focus:text-gray-300 " href="">{{ $service->name }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

            <a href=""
                class="block font-semibold text-[#120d27] py-2 px-4 hover:text-primary-one">Blogs</a>

            <a href="{{route('contact-us')}}"
                class="block font-semibold text-[#120d27] py-2 px-4 hover:text-primary-one">Contact Us</a>
            <a href="{{route('login')}}">
                <button type="button" class="bg-primary-one text-white space-x-1 md:pt-0 md:pl-0 py-2 px-4 rounded-lg text-sm text-center mr-3 md:mr-0">
                <i class="fa-solid fa-lock fa-beat text-white"></i>
                <span class="font-semibold"> @if (Auth::user())
                    {{ Auth::user()->name }}
                    @else
                    Login
                    @endif</span> </button>
            </a>
            <div class="md:hidden flex justify-start items-center w-2/4">
                <a href="{{route('get-quote')}}" class=" block font-semibold bg-primary-one text-white py-2 px-4  animate-waving-hand rounded-lg">Order Now</a>
            </div>
            <a href="{{route('get-quote')}}" class="hidden  md:block font-semibold bg-primary-one text-white py-2 px-4 animate-waving-hand rounded-lg ml-2">Order
                Now</a>
        </nav>
    </div>
</div>
<nav id="sticky" class="hidden sticky top-0 shadow-lg z-10 opacity-100  " style="background-color: rgb(255, 255, 255, 0.9);">
    <div x-data="{ open: false }"
            class="flex flex-col max-w-screen-xl px-2 mx-auto lg:items-center lg:justify-between lg:flex-row  ">
            <div class="flex flex-row items-center justify-between">
                <a class="flex items-center py-2 px-2" href="{{ route('home') }}">
                    <img src="../imgs/Logo-03.png" alt="Logo" class="h-10 mt-3">
                </a>
                <button class="lg:hidden rounded-lg focus:outline-none focus:shadow-outline" @click="open = !open">
                    <svg fill="currentColor" viewBox="0 0 22 22" class="w-6 h-6">
                        <path x-show="!open" fill-rule="evenodd"
                            d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM9 15a1 1 0 011-1h6a1 1 0 110 2h-6a1 1 0 01-1-1z"
                            clip-rule="evenodd"></path>
                        <path x-show="open" fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd" style="display: none;"></path>
                    </svg>
                </button>
            </div>
            <nav :class="{'flex': open, 'hidden': !open}"
                class="flex-col flex-grow pb-4 lg:pb-0 hidden lg:flex lg:justify-end lg:flex-row">

                <a href="{{ route('home') }}"  class="block font-semibold text-[#120d27] py-2 px-4 ">Home</a>

                <a href="{{ route('about-us') }}" class="block font-semibold text-primary-one py-2 px-4 ">About</a>
                <ul class="lg:flex toggleable hidden md:block">
                    <li class=" group dropdown mt-[0.5rem] text-black hover:text-primary-one cursor-pointer font-semibold text-base tracking-wide">
                        <a href="" class="md:mx-2 lg:mx-0 xl:mx-2" for="toggle-one">Services</a>
                        <div class=" group-hover:block dropdown-menu hidden">
                            <div role="toggle"
                                class="toggle-input group-hover:block hidden hover:text-white mega-menu z-10 sm:mb-0 bg-primary-one mt-2px ">
                                <div class="w-full flex flex-wrap justify-between my-5">
                                    <div class="flex flex-row font-normal uppercase">
                                        {{-- @if(!empty($services))
                                        @for ($i=0; $i<5; $i++)


                                        <ul class="w-full mx-2 xl:pt-2 ">
                                        @for ($x=0; $x<=3; $x++)

                                        <li class="py-1">
                                            <a href="" class="block p-2 text-sm text-black"> {{ $services[$x]->name }} </a>
                                        </li>

                                        @endfor
                                    </ul>
                                    @endfor
                                    @endif --}}

                                    {{-- **** --}}

                                    {{-- @for($i = 1; $i<=10; $i++) --}}
                                    {{-- @if($i == 4) --}}
                                      {{-- skip 4 then continue --}}
                                      {{-- @continue --}}
                                    {{-- @endif --}}
                                    {{-- @if($i == 7) --}}
                                    {{-- loop escape after 7--}}
                                      {{-- @break --}}
                                    {{-- @endif --}}
                                    {{-- {{$i}} --}}
                                  {{-- @endfor --}}

                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>

            <a href="{{route('contact-us')}}"
                class="block font-semibold text-[#120d27] py-2 px-4 hover:text-primary-one">Contact Us</a>
            <div class="md:hidden flex justify-start items-center w-2/4">
            <a href="{{route('get-quote')}}" class=" block font-semibold bg-primary-one text-white py-2 px-4  animate-waving-hand rounded-lg">Order
                Now</a>
            </div>
            <a href="{{route('get-quote')}}" class="hidden  md:block font-semibold bg-primary-one text-white py-2 px-4  animate-waving-hand rounded-lg">Order
                Now</a>
     </div>
</nav>
<script>
    window.addEventListener("scroll", function () {
        var header = document.querySelector("#sticky");
        header.classList.toggle("hidden", window.scrollY < 168);
        console.log( window.scrollY  )
    });

</script>
