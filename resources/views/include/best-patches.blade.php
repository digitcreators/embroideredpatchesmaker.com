<style>
    .main-section {
        background-image:url("{{asset('images/banner1.webp')}}");
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center;
    }

    .steps-box {
        width: 90px;
        height: 90px;
        margin-top: -45px;
        background: #dc2626;
    }

    .bg-\[\#fef9f8\] {
        --tw-bg-opacity: 1;
        background-color: rgb(252 249 248);
    }

    .bg-\[\#f9e6e6\] {
        --tw-bg-opacity: 1;
        border: 1px solid #e1e0e0;
        background-color: rgb(249 230 230);
    }

    @media (max-width:767px) {
        .main-section {
            background-image: none;
        }
    }

    /*    .h2-line {*/
    /*    align-items: center;*/
    /*    display: flex;*/
    /*    gap: 2rem;*/
    /*    justify- center;*/
    /*}*/
    /*.h2-line:after, .h2-line:before {*/
    /*    all: unset;*/
    /*    border-top: 1px solid #dadada;*/
    /*     "";*/
    /*    flex: 1;*/
    /*}*/
    .card {
        box-shadow: inset 0px 0px 9px 2px var(--color-secondary);
    }

    .card-box {
        display: flex;
        flex-wrap: wrap;
        scroll-behavior: smooth;
        transition: all 0.3s ease;
    }

    .card:hover {
    background-position: 80% 20%;
    filter: contrast(1.2) brightness(1.09);
    transform: scale(1.06);
}
    .patches-btn {
        border: 2px solid var(--color-primary);
        background: var(--color-secondary);
        color: white;
        /* border-top-left-radius: 0.5rem !important;
        border-bottom-right-radius: 0.5rem !important; */
        font-size: 1rem;
    }

    .patches-btn:hover {
        background: white;
        color: #193038;
        transition: 0.3s;
    }

    .border-primary-one {
        border-bottom: 2px solid black;
    }

    .w-1\/5 {
        width: 100%;
    }

    .cursor-grab {
        cursor: pointer !important;
    }

    @media (min-width: 1024px) {
        .lg\:px-20 {
            padding-left: 5rem !important;
            padding-right: 5rem !important;
        }
    }

    .selectedPatch {
        border-color: #ef7e40;
        background: linear-gradient(346deg, #15333d3d, #15333dd1);
    }
</style>

<div class="py-16 bg-primary" style="--btn-primary: #FF7F26; ">
    <div class="flex justify-center">
        <div class="">
            <p class="text-lg text-white highlight-text">
                Welcome to Embroidered Patches Maker 
            </p>
            <hr class="border border-primary-one sm:mx-0 w-1/5 my-2 mx-auto">
            <p class="text-3xl font-semibold text-white c-text">Season’s Best Patches</p>
        </div>
    </div>


    <div class="card-box mt-10">
        <div class="lg:px-20 px-5 grid grid-cols-1 lg:grid-cols-4 md:grid-cols-2 gap-6">
            <div class="card part2 hover-tag bg-white rounded-lg overflow-visible w-[23.875%]" data-aos="fade-right">
                <div class="flex flex-col items-center gap-0 px-4 py-5 overflow-hidden">
                    <h3
                        class="card-title text-xl text-center h-8 font-semibold overflow-hidden text-ellipsis whitespace-nowrap">
                        Hat Patches
                    </h3>

                    <div class="img-list order-first mx-auto">
                        <div class="list-box flex overflow-x-auto cursor-default">
                            <img src="{{asset('images/hat-modal.webp')}}" alt="Hat Patches" title="Hat Patches"
                                loading="lazy" class="sele w-full object-contain">
                        </div>
                    </div>

                    <div class="flex space-x-1 py-2 text-yellow-400">
                        <!-- Star 1 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Repeat for stars 2-5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 3 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 4 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>
                    </div>

                    <div class="card-text mx-auto max-w-[90%] flex-1 opacity-100 text-center">
                        Transform your plain hat into a statement piece with Hat Patches the ultimate way to showcase your style.
                    </div>

                    <div class="mt-4 text-xl flex gap-4 justify-between">
                        <button class="patches-btn h-12 p-3 flex items-center justify-center rounded-none cursor-grab"
                            data-service="Hat Patches" onclick="selectService(this)">
                            Free Quote
                        </button>
                        <a href="{{ route('custom-hat-patches') }}"
                            class="patches-btn h-12 p-3 flex items-center justify-center cursor-grab rounded-none">
                            Read More
                        </a>
                    </div>

                </div>
            </div>
            <div class="card part2 hover-tag bg-white rounded-lg overflow-visible w-[23.875%]" data-aos="fade-up">
                <div class="flex flex-col items-center gap-0 px-4 py-5 overflow-hidden">
                    <h3
                        class="card-title text-xl text-center h-8 overflow-hidden font-semibold text-ellipsis whitespace-nowrap">
                        Name Patches
                    </h3>

                    <div class="img-list order-first mx-auto">
                        <div class="list-box flex overflow-x-auto cursor-default">
                            <img src="{{asset('images/name-modal.webp')}}" alt="Name Patches" title="Name Patches"
                                loading="lazy" class="sele w-full object-contain">
                        </div>
                    </div>

                    <div class="flex space-x-1 py-2 text-yellow-400">
                        <!-- Star 1 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Repeat for stars 2-5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 3 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 4 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>
                    </div>

                    <!--<div class="price-list relative z-10 mr-8 -mt-9 w-max h-9 leading-9 self-end text-right font-bold">-->
                    <!--  <span>As Low As </span>-->
                    <!--  <label class="text-[#FF7F26]">CA$0.87</label>-->
                    <!--</div>-->

                    <div class="card-text mx-auto max-w-[90%] flex-1 opacity-100 text-center">
                        Custom name patches made for uniforms, workwear, bags, and everyday identification with clean stitching quality.
                    </div>

                    <div class="mt-4 text-xl flex gap-4 justify-between">
                        <button class="patches-btn h-12 p-3 flex items-center justify-center rounded-none cursor-grab"
                            data-service="Name Patches" onclick="selectService(this)">
                            Free Quote
                        </button>
                        <a href="{{ route('name-patches') }}"
                            class="patches-btn h-12 p-3 flex items-center justify-center cursor-grab rounded-none">
                            Read More
                        </a>
                    </div>
                </div>
            </div>
            <div class="card part2 hover-tag bg-white rounded-lg overflow-visible w-[23.875%]" data-aos="fade-down">
                <div class="flex flex-col items-center gap-0 px-4 py-5 overflow-hidden">
                    <h3
                        class="card-title text-xl text-center h-8 overflow-hidden font-semibold text-ellipsis whitespace-nowrap">
                        Motorcycle Patches
                    </h3>

                    <div class="img-list order-first mx-auto">
                        <div class="list-box flex overflow-x-auto cursor-default">
                            <img src="{{asset('images/motorcycle-modal.webp')}}" alt="Motorcycle Patches"
                                title="Motorcycle Patches" loading="lazy" class="sele w-full object-contain">
                        </div>
                    </div>

                    <div class="flex space-x-1 py-2 text-yellow-400">
                        <!-- Star 1 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Repeat for stars 2-5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 3 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 4 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>
                    </div>

                    <div class="card-text mx-auto max-w-[90%] flex-1 opacity-100 text-center">
                        Bold motorcycle patches designed for jackets and vests, adding identity, attitude, and long-lasting durability quality.
                    </div>

                    <div class="mt-4 text-xl flex gap-4 justify-between">
                        <button class="patches-btn h-12 p-3 flex items-center justify-center rounded-none cursor-grab"
                            data-service="Motorcycle Patches" onclick="selectService(this)">
                            Free Quote
                        </button>
                        <a href="{{ route('motorcycle-patches') }}"
                            class="patches-btn h-12 p-3 flex items-center justify-center cursor-grab rounded-none">
                            Read More
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card part2 hover-tag bg-white rounded-lg overflow-visible w-[23.875%]" data-aos="fade-left">
                <div class="flex flex-col items-center gap-0 px-4 py-5 overflow-hidden">
                    <h3
                        class="card-title text-xl text-center h-8 overflow-hidden text-ellipsis font-semibold whitespace-nowrap">
                        Logo Patches
                    </h3>

                    <div class="img-list order-first mx-auto">
                        <div class="list-box flex overflow-x-auto cursor-default">
                            <img src="{{asset('images/logo-modal.webp')}}" alt="Logo Patches" title="Logo Patches"
                                loading="lazy" class="sele w-full object-contain">
                        </div>
                    </div>

                    <div class="flex space-x-1 py-2 text-yellow-400">
                        <!-- Star 1 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Repeat for stars 2-5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 3 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 4 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>
                    </div>

                    <div class="card-text mx-auto max-w-[90%] flex-1 opacity-100 text-center">
                        Custom logo patches created for businesses, teams, and brands, delivering professional appearance with durable stitching.
                    </div>

                    <div class="mt-4 text-xl flex gap-4 justify-between">
                        <button class="patches-btn h-12 p-3 flex items-center justify-center rounded-none cursor-grab"
                            data-service="Logo Patches" onclick="selectService(this)">
                            Free Quote
                        </button>
                        <a href="{{ route('logo-patches') }}"
                            class="patches-btn h-12 p-3 flex items-center justify-center cursor-grab rounded-none">
                            Read More
                        </a>
                    </div>
                </div>
            </div>
            <div class="card part2 hover-tag bg-white rounded-lg overflow-visible w-[23.875%]" data-aos="fade-right">
                <div class="flex flex-col items-center gap-0 px-4 py-5 overflow-hidden">
                    <h3
                        class="card-title text-xl text-center h-8 overflow-hidden font-semibold text-ellipsis whitespace-nowrap">
                        Velcro Patches
                    </h3>

                    <div class="img-list order-first mx-auto">
                        <div class="list-box flex overflow-x-auto cursor-default">
                            <img src="{{asset('images/velcro-modal.webp')}}" alt="Velcro Patches" title="Velcro Patches"
                                loading="lazy" class="sele w-full object-contain">
                        </div>
                    </div>

                    <div class="flex space-x-1 py-2 text-yellow-400">
                        <!-- Star 1 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Repeat for stars 2-5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 3 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 4 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>
                    </div>

                    <div class="card-text mx-auto max-w-[90%] flex-1 opacity-100 text-center">
                        Velcro patches made for easy attachment on uniforms, tactical gear, bags, and interchangeable branding use.
                    </div>

                    <div class="mt-4 text-xl flex gap-4 justify-between">
                        <button class="patches-btn h-12 p-3 flex items-center justify-center rounded-none cursor-grab"
                            data-service="Velcro Patches" onclick="selectService(this)">
                            Free Quote
                        </button>
                        <a href="{{ route('velcro-patches') }}"
                            class="patches-btn h-12 p-3 flex items-center justify-center cursor-grab rounded-none">
                            Read More
                        </a>
                    </div>
                </div>
            </div>
            <div class="card part2 hover-tag bg-white rounded-lg overflow-visible w-[23.875%]" data-aos="fade-up">
                <div class="flex flex-col items-center gap-0 px-4 py-5 overflow-hidden">
                    <h3
                        class="card-title text-xl text-center h-8 overflow-hidden font-semibold text-ellipsis whitespace-nowrap">
                        Jacket Patches
                    </h3>

                    <div class="img-list order-first mx-auto">
                        <div class="list-box flex overflow-x-auto cursor-default">
                            <img src="{{asset('images/jacket-modal.webp')}}" alt="Jacket Patches" title="Jacket Patches"
                                loading="lazy" class="sele w-full object-contain">
                        </div>
                    </div>

                    <div class="flex space-x-1 py-2 text-yellow-400">
                        <!-- Star 1 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Repeat for stars 2-5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 3 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 4 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>
                    </div>

                    <div class="card-text mx-auto max-w-[90%] flex-1 opacity-100 text-center">
                        Stylish jacket patches designed to enhance denim, leather, and varsity jackets with durable stitching quality.
                    </div>

                    <div class="mt-4 text-xl flex gap-4 justify-between">
                        <button class="patches-btn h-12 p-3 flex items-center justify-center rounded-none cursor-grab"
                            data-service="Jacket Patches" onclick="selectService(this)">
                            Free Quote
                        </button>
                        <a href="{{ route('jacket-patches') }}"
                            class="patches-btn h-12 p-3 flex items-center justify-center cursor-grab rounded-none">
                            Read More
                        </a>
                    </div>
                </div>
            </div>
            <div class="card part2 hover-tag bg-white rounded-lg overflow-visible w-[23.875%]" data-aos="fade-down">
                <div class="flex flex-col items-center gap-0 px-4 py-5 overflow-hidden">
                    <h3
                        class="card-title text-xl text-center h-8 overflow-hidden font-semibold text-ellipsis whitespace-nowrap">
                        Uniform Patches
                    </h3>

                    <div class="img-list order-first mx-auto">
                        <div class="list-box flex overflow-x-auto cursor-default">
                            <img src="{{asset('images/uniform-modal.webp')}}" alt="Uniform Patches"
                                title="Uniform Patches" loading="lazy" class="sele w-full object-contain">
                        </div>
                    </div>

                    <div class="flex space-x-1 py-2 text-yellow-400">
                        <!-- Star 1 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Repeat for stars 2-5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 3 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 4 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>
                    </div>

                    <div class="card-text mx-auto max-w-[90%] flex-1 opacity-100 text-center">
                        Uniform patches designed for schools, workplaces, and organizations, ensuring clear identification and professional, long-lasting quality.
                    </div>

                    <div class="mt-4 text-xl flex gap-4 justify-between">
                        <button class="patches-btn h-12 p-3 flex items-center justify-center rounded-none cursor-grab"
                            data-service="Uniform Patches" onclick="selectService(this)">
                            Free Quote
                        </button>
                        <a href="{{ route('uniform-patches') }}"
                            class="patches-btn h-12 p-3 flex items-center justify-center cursor-grab rounded-none">
                            Read More
                        </a>
                    </div>
                </div>
            </div>
            <div class="card part2 hover-tag bg-white rounded-lg overflow-visible w-[23.875%]" data-aos="fade-left">
                <div class="flex flex-col items-center gap-0 px-4 py-5 overflow-hidden">
                    <h3
                        class="card-title text-xl text-center h-8 overflow-hidden font-semibold text-ellipsis whitespace-nowrap">
                        Vector Art
                    </h3>

                    <div class="img-list order-first mx-auto">
                        <div class="list-box flex overflow-x-auto cursor-default">
                            <img src="{{asset('images/vector-modal.webp')}}" alt="Vector Art" title="Vector Art"
                                loading="lazy" class="sele w-full object-contain">
                        </div>
                    </div>

                    <div class="flex space-x-1 py-2 text-yellow-400">
                        <!-- Star 1 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Repeat for stars 2-5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 3 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 4 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>
                    </div>

                    <div class="card-text mx-auto max-w-[90%] flex-1 opacity-100 text-center">
                        Vector art patches crafted with precise designs, perfect for custom embroidery on clothing, bags, and accessories.
                    </div>

                    <div class="mt-4 text-xl flex gap-4 justify-between">
                        <button class="patches-btn h-12 p-3 flex items-center justify-center rounded-none cursor-grab"
                            data-service="Vector Art" onclick="selectService(this)">
                            Free Quote
                        </button>
                        <a href="{{ route('vector-art') }}"
                            class="patches-btn h-12 p-3 flex items-center justify-center cursor-grab rounded-none">
                            Read More
                        </a>
                    </div>
                </div>
            </div>
            <div class="card part2 hover-tag bg-white rounded-lg overflow-visible w-[23.875%]" data-aos="fade-right">
                <div class="flex flex-col items-center gap-0 px-4 py-5 overflow-hidden">
                    <h3
                        class="card-title text-xl text-center font-semibold h-8 overflow-hidden text-ellipsis whitespace-nowrap">
                        Business Patches
                    </h3>

                    <div class="img-list order-first mx-auto">
                        <div class="list-box flex overflow-x-auto cursor-default">
                            <img src="{{asset('images/business-modal.webp')}}" alt="Business Patches"
                                title="Business Patches" loading="lazy" class="sele w-full object-contain">
                        </div>
                    </div>

                    <div class="flex space-x-1 py-2 text-yellow-400">
                        <!-- Star 1 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Repeat for stars 2-5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 3 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 4 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>
                    </div>

                    <div class="card-text mx-auto max-w-[90%] flex-1 opacity-100 text-center">
                        Business patches designed to showcase company logos and branding on uniforms, bags, and promotional apparel effectively.
                    </div>

                    <div class="mt-4 text-xl flex gap-4 justify-between">
                        <button class="patches-btn h-12 p-3 flex items-center justify-center rounded-none cursor-grab"
                            data-service="Business Patches" onclick="selectService(this)">
                            Free Quote
                        </button>
                        <a href="{{ route('business-patches') }}"
                            class="patches-btn h-12 p-3 flex items-center justify-center cursor-grab rounded-none">
                            Read More
                        </a>
                    </div>
                </div>
            </div>
            <div class="card part2 hover-tag bg-white rounded-lg overflow-visible w-[23.875%]" data-aos="fade-up">
                <div class="flex flex-col items-center gap-0 px-4 py-5 overflow-hidden">
                    <h3
                        class="card-title text-xl text-center h-8 font-semibold overflow-hidden text-ellipsis whitespace-nowrap">
                        Police Patches
                    </h3>

                    <div class="img-list order-first mx-auto">
                        <div class="list-box flex overflow-x-auto cursor-default">
                            <img src="{{asset('images/police-modal.webp')}}" alt="Police Patches" title="Police Patches"
                                loading="lazy" class="sele w-full object-contain">
                        </div>
                    </div>

                    <div class="flex space-x-1 py-2 text-yellow-400">
                        <!-- Star 1 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Repeat for stars 2-5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 3 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 4 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>
                    </div>

                    <div class="card-text mx-auto max-w-[90%] flex-1 opacity-100 text-center">
                        Police patches designed for uniforms and jackets, representing authority, department identity, and professional appearance.
                    </div>

                    <div class="mt-4 text-xl flex gap-4 justify-between">
                        <button class="patches-btn h-12 p-3 flex items-center justify-center rounded-none cursor-grab"
                            data-service="Police Patches" onclick="selectService(this)">
                            Free Quote
                        </button>
                        <a href="{{ route('police-patches') }}"
                            class="patches-btn h-12 p-3 flex items-center justify-center cursor-grab rounded-none">
                            Read More
                        </a>
                    </div>
                </div>
            </div>
            <div class="card part2 hover-tag bg-white rounded-lg overflow-visible w-[23.875%]" data-aos="fade-down">
                <div class="flex flex-col items-center gap-0 px-4 py-5 overflow-hidden">
                    <h3
                        class="card-title text-xl text-center h-8 overflow-hidden font-semibold text-ellipsis whitespace-nowrap">
                        Iron On Patches
                    </h3>

                    <div class="img-list order-first mx-auto">
                        <div class="list-box flex overflow-x-auto cursor-default">
                            <img src="{{asset('images/modal-iron.webp')}}" alt="Iron On Patches" title="Iron On Patches"
                                loading="lazy" class="sele w-full object-contain">
                        </div>
                    </div>

                    <div class="flex space-x-1 py-2 text-yellow-400">
                        <!-- Star 1 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Repeat for stars 2-5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 3 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 4 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>
                    </div>

                    <div class="card-text mx-auto max-w-[90%] flex-1 opacity-100 text-center">
                        Iron-on patches for easy application on clothing, bags, and accessories, offering durable and stylish customization.
                    </div>

                    <div class="mt-4 text-xl flex gap-4 justify-between">
                        <button class="patches-btn h-12 p-3 flex items-center justify-center rounded-none cursor-grab"
                            data-service="Iron Patches" onclick="selectService(this)">
                            Free Quote
                        </button>
                        <a href="{{ route('iron-patches') }}"
                            class="patches-btn h-12 p-3 flex items-center justify-center cursor-grab rounded-none">
                            Read More
                        </a>
                    </div>
                </div>
            </div>
            <div class="card part2 hover-tag bg-white rounded-lg overflow-visible w-[23.875%]" data-aos="fade-left">
                <div class="flex flex-col items-center gap-0 px-4 py-5 overflow-hidden">
                    <h3
                        class="card-title text-xl text-center font-semibold h-8 overflow-hidden text-ellipsis whitespace-nowrap">
                        Military Patches
                    </h3>

                    <div class="img-list order-first mx-auto">
                        <div class="list-box flex overflow-x-auto cursor-default">
                            <img src="{{asset('images/modal-military.webp')}}" alt="Military Patches"
                                title="Military Patches" loading="lazy" class="sele w-full object-contain">
                        </div>
                    </div>

                    <div class="flex space-x-1 py-2 text-yellow-400">
                        <!-- Star 1 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Repeat for stars 2-5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 3 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 4 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>
                    </div>

                    <div class="card-text mx-auto max-w-[90%] flex-1 opacity-100 text-center">
                        Military patches crafted for uniforms, jackets, and gear, providing authentic design, durability, and professional appearance.
                    </div>

                    <div class="mt-4 text-xl flex gap-4 justify-between">
                        <button class="patches-btn h-12 p-3 flex items-center justify-center rounded-none cursor-grab"
                            data-service="Military Patches" onclick="selectService(this)">
                            Free Quote
                        </button>
                        <a href="{{ route('military-patches') }}"
                            class="patches-btn h-12 p-3 flex items-center justify-center cursor-grab rounded-none">
                            Read More
                        </a>
                    </div>
                </div>
            </div>
            <div class="card part2 hover-tag bg-white rounded-lg overflow-visible w-[23.875%]" data-aos="fade-right">
                <div class="flex flex-col items-center gap-0 px-4 py-5 overflow-hidden">
                    <h3
                        class="card-title text-xl text-center h-8 font-semibold overflow-hidden text-ellipsis whitespace-nowrap">
                        Fire Department Patches
                    </h3>

                    <div class="img-list order-first mx-auto">
                        <div class="list-box flex overflow-x-auto cursor-default">
                            <img src="{{asset('images/fire-modal.webp')}}" alt="Fire Department Patches"
                                title="Fire Department Patches" loading="lazy" class="sele w-full object-contain">
                        </div>
                    </div>

                    <div class="flex space-x-1 py-2 text-yellow-400">
                        <!-- Star 1 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Repeat for stars 2-5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 3 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 4 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>
                    </div>

                    <div class="card-text mx-auto max-w-[90%] flex-1 opacity-100 text-center">
                        Fire department patches designed for uniforms and jackets, showcasing rank, identity, and professional firefighter pride.
                    </div>

                    <div class="mt-4 text-xl flex gap-4 justify-between">
                        <button class="patches-btn h-12 p-3 flex items-center justify-center rounded-none cursor-grab"
                            data-service="Fire Department Patches" onclick="selectService(this)">
                            Free Quote
                        </button>
                        <a href="{{ route('fire-department-patches') }}"
                            class="patches-btn h-12 p-3 flex items-center justify-center cursor-grab rounded-none">
                            Read More
                        </a>
                    </div>
                </div>
            </div>
            <div class="card part2 hover-tag bg-white rounded-lg overflow-visible w-[23.875%]" data-aos="fade-up">
                <div class="flex flex-col items-center gap-0 px-4 py-5 overflow-hidden">
                    <h3
                        class="card-title text-xl text-center h-8 overflow-hidden font-semibold text-ellipsis whitespace-nowrap">
                        Soccer Patches
                    </h3>

                    <div class="img-list order-first mx-auto">
                        <div class="list-box flex overflow-x-auto cursor-default">
                            <img src="{{asset('images/soccer-modal.webp')}}" alt="Soccer Patches" title="Soccer Patches"
                                loading="lazy" class="sele w-full object-contain">
                        </div>
                    </div>

                    <div class="flex space-x-1 py-2 text-yellow-400">
                        <!-- Star 1 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Repeat for stars 2-5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 3 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 4 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>
                    </div>

                    <div class="card-text mx-auto max-w-[90%] flex-1 opacity-100 text-center">
                       Soccer patches made for team uniforms, jackets, and bags, displaying club logos and player identification proudly.
                    </div>

                    <div class="mt-4 text-xl flex gap-4 justify-between">
                        <button class="patches-btn h-12 p-3 flex items-center justify-center rounded-none cursor-grab"
                            data-service="Soccer Patches" onclick="selectService(this)">
                            Free Quote
                        </button>
                        <a href="{{ route('soccer-patches') }}"
                            class="patches-btn h-12 p-3 flex items-center justify-center cursor-grab rounded-none">
                            Read More
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card part2 hover-tag bg-white rounded-lg overflow-visible w-[23.875%]" data-aos="fade-down">
                <div class="flex flex-col items-center gap-0 px-4 py-5 overflow-hidden">
                    <h3
                        class="card-title text-xl text-center font-semibold h-8 overflow-hidden text-ellipsis whitespace-nowrap">
                        Morale Patches
                    </h3>

                    <div class="img-list order-first mx-auto">
                        <div class="list-box flex overflow-x-auto cursor-default">
                            <img src="{{asset('images/morale-modal.webp')}}" alt="Morale Patches" title="Morale Patches"
                                loading="lazy" class="sele w-full object-contain">
                        </div>
                    </div>

                    <div class="flex space-x-1 py-2 text-yellow-400">
                        <!-- Star 1 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Repeat for stars 2-5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 3 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 4 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>
                    </div>

                    <div class="card-text mx-auto max-w-[90%] flex-1 opacity-100 text-center">
                       Morale patches designed for uniforms, backpacks, and jackets, adding personality, humor, and unique expression for enthusiasts.
                    </div>

                    <div class="mt-4 text-xl flex gap-4 justify-between">
                        <button class="patches-btn h-12 p-3 flex items-center justify-center rounded-none cursor-grab"
                            data-service="Morale Patches" onclick="selectService(this)">
                            Free Quote
                        </button>
                        <a href="{{ route('morale-patches') }}"
                            class="patches-btn h-12 p-3 flex items-center justify-center cursor-grab rounded-none">
                            Read More
                        </a>
                    </div>
                </div>
            </div>
            <div class="card part2 hover-tag bg-white rounded-lg overflow-visible w-[23.875%]" data-aos="fade-left">
                <div class="flex flex-col items-center gap-0 px-4 py-5 overflow-hidden">
                    <h3
                        class="card-title text-xl text-center font-semibold h-8 overflow-hidden text-ellipsis whitespace-nowrap">
                        PVC Patches
                    </h3>

                    <div class="img-list order-first mx-auto">
                        <div class="list-box flex overflow-x-auto cursor-default">
                            <img src="{{asset('images/pvc-modal.webp')}}" alt="PVC Patches" title="PVC Patches"
                                loading="lazy" class="sele w-full object-contain">
                        </div>
                    </div>

                    <div class="flex space-x-1 py-2 text-yellow-400">
                        <!-- Star 1 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Repeat for stars 2-5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 3 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 4 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>

                        <!-- Star 5 -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927a1 1 0 011.902 0l1.105 3.405a1 1 0 00.95.69h3.584c.97 0 1.371 1.24.588 1.81l-2.9 2.107a1 1 0 00-.364 1.118l1.105 3.405c.3.921-.755 1.688-1.54 1.118l-2.9-2.107a1 1 0 00-1.176 0l-2.9 2.107c-.784.57-1.838-.197-1.54-1.118l1.105-3.405a1 1 0 00-.364-1.118L2.822 8.832c-.783-.57-.381-1.81.588-1.81h3.584a1 1 0 00.95-.69l1.105-3.405z" />
                        </svg>
                    </div>

                    <div class="card-text mx-auto max-w-[90%] flex-1 opacity-100 text-center">
                        Durable PVC patches perfect for jackets, bags, and uniforms, offering vibrant designs and long-lasting wear.
                    </div>

                    <div class="mt-4 text-xl flex gap-4 justify-between">
                        <button class="patches-btn h-12 p-3 flex items-center justify-center rounded-none cursor-grab"
                            data-service="PVC / Rubber Badges" onclick="selectService(this)">
                            Free Quote
                        </button>
                        <a href="{{ route('pvc-patches') }}"
                            class="patches-btn h-12 p-3 flex items-center justify-center cursor-grab rounded-none">
                            Read More
                        </a>
                    </div>
                </div>
            </div>



        </div>
    </div>
</div>
@include('include.modal')

<!-- Success Modal -->
@section('scripts')
<script>
    function selectService(button) {
        const selectedService = button.getAttribute('data-service').trim();
        const radioButtons = document.querySelectorAll('input[name="patch_type"]');
        let selectedSlideIndex = -1;

        radioButtons.forEach((radio, index) => {
            const label = radio.closest('label');
            const cardDiv = label?.closest('div');
            const labelText = label ? label.querySelector('span.label-text') : null;

            if (radio.value.trim() === selectedService) {
                radio.checked = true;
                radio.dispatchEvent(new Event('change'));

                // ✅ Update order summary
                const summarySpan = document.getElementById('badges_type');
                if (summarySpan) summarySpan.textContent = selectedService;

                if (cardDiv) cardDiv.classList.add('selectedPatch');
                if (labelText) {
                    labelText.innerHTML = '<i class="fa-regular fa-square-check"></i> Selected';
                    labelText.classList.add('text-white');
                }

                // ✅ Scroll to the correct swiper slide
                const slide = radio.closest('.swiper-slide');
                if (slide && slide.parentElement) {
                    const slides = Array.from(slide.parentElement.children);
                    selectedSlideIndex = slides.indexOf(slide);
                }
            } else {
                radio.checked = false;
                if (cardDiv) cardDiv.classList.remove('selectedPatch');
                if (labelText) {
                    labelText.textContent = 'Select';
                    labelText.classList.remove('text-white');
                }
            }
        });

        // ✅ Trigger Swiper slide scroll
        if (selectedSlideIndex >= 0 && window.swiper) {
            window.swiper.slideTo(selectedSlideIndex, 500);
        }

        // ✅ Open the modal
        const modal = document.getElementById("order-modal");
        if (modal) modal.classList.remove("hidden");

        // ✅ Optionally update modal with selected service
        const selectedServiceLabel = document.getElementById("selected-service");
        if (selectedServiceLabel) {
            selectedServiceLabel.textContent = `Service Selected: ${selectedService}`;
        }
    }

    // Optional: Close modal function
    function closeOrderModal() {
        const modal = document.getElementById("order-modal");
        if (modal) modal.classList.add("hidden");
    }

    // Optional: Close when clicking on backdrop
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById("order-modal");
        if (modal) {
            modal.addEventListener("click", function (e) {
                if (e.target === modal) {
                    closeOrderModal();
                }
            });
        }
    });
</script>

@endsection