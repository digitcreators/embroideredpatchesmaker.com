<style>
	.services-dropdown {
		box-shadow: 0px 0px 5px 1px var(--color-primary);
		border-top: 3px solid var(--color-primary);
		border-bottom: 3px solid var(--color-primary);
		position: absolute;
		background: white;
		color: #193038;
		z-index: 1;
		font-size: 14px;
		border-radius: 0.3rem;
	}

	.services-dropdown a {
		font-weight: 500;
		font-size: smaller;
	}

	.services-dropdown li:hover {
		background: var(--color-secondary);
		color: white !important;
	}

	.services-dropdown li a:hover {
		color: white !important;
	}

	.group:hover .group-hover\:block {
		display: block;
	}

	.z-10 {
		z-index: 10;
	}

	.left-0 {
		left: 0px;
	}

	.mega-menu {
		font-family: system-ui;
		font-size: 17px;
		left: 36rem;
		top: 9rem;
		width: 22%;
	}



	@media (max-width: 567px) {
		.hidden {
			display: none;
		}
	}

	.mega-menu a:hover {
		color: #fff !important;
		background-color: #02225d !important;
		border-radius: 5px;
		padding: 9px;
	}

	@media (min-width: 1024px) {
		.lg\:border-r {
			border-right-width: 2px;
		}
	}

	/* since nested groupes are not supported we have to use
    regular css for the nested dropdowns
    */
	li>ul {
		transform: translatex(100%) scale(0)
	}

	li:hover>ul {
		transform: translatex(101%) scale(1)
	}

	li>button svg {
		transform: rotate(-90deg)
	}

	li:hover>button svg {
		transform: rotate(-270deg)
	}

	/* Below styles fake what can be achieved with the tailwind config
    you need to add the group-hover variant to scale and define your custom
    min width style.
        See https://codesandbox.io/s/tailwindcss-multilevel-dropdown-y91j7?file=/index.html
        for implementation with config file
    */
	.group:hover .group-hover\:scale-100 {
		transform: scale(1)
	}

	.group:hover .group-hover\:-rotate-180 {
		transform: rotate(180deg)
	}

	.scale-0 {
		transform: scale(0)
	}

	.min-w-32 {
		min-width: 8rem
	}

	.right-4 {
		right: -4rem;
	}

	@media (max-width: 767px) {
		.right-4 {
			right: 10rem;
			width: 14rem;
		}
		.-top-\[10rem\]{
		    right: -8rem;
		}
		.-top-\[15rem\]{
		   right: -9rem;
		}
	}

	@media (min-width: 1024px) {

		.lg\:justify-between {
			justify-content: space-between;
		}

	}

	/* MOBILE NAV FIX ONLY */
	@media (max-width: 1023px) {
		#collapseMenu {
			flex-direction: column;
			width: 100%;
			margin-top: 1rem;
		}

		#collapseMenu>li {
			width: 100%;
			padding-top: 0.5rem;
			padding-bottom: 0.5rem;
			border-bottom: 1px solid #e5e7eb;
			/* Tailwind gray-200 */
		}
	}
@media only screen 
and (device-width: 375px) 
and (device-height: 667px) 
and (-webkit-device-pixel-ratio: 2) {

    .right-4 {
        right: 7rem;
        width: 14rem;
    }
}
.free-quote-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
    color: #fff;
    text-decoration: none;
    
     animation: wobbleGlow 3s ease-in-out infinite;
}

/* Wobble + glow animation */
@keyframes wobbleGlow {
    0%   { transform: rotate(0deg) scale(1); box-shadow: 0 4px 12px rgba(255,178,0,0.4); }
    25%  { transform: rotate(-3deg) scale(1.05); box-shadow: 0 6px 16px rgba(255,178,0,0.5); }
    50%  { transform: rotate(3deg) scale(1); box-shadow: 0 4px 12px rgba(255,178,0,0.4); }
    75%  { transform: rotate(-2deg) scale(1.05); box-shadow: 0 6px 16px rgba(255,178,0,0.5); }
    100% { transform: rotate(0deg) scale(1); box-shadow: 0 4px 12px rgba(220,38,38,0.4); }
}
</style>
    <div class="topbar min-h-[40px] px-5 lg:px-10 py-3 flex flex-col lg:flex-row items-center justify-between gap-3 lg:gap-0 text-center lg:text-left">

			<!-- Left: Reviews -->
			<div class="flex items-center justify-center lg:justify-start">
				<a href="https://reviewsbank.org/review/embroideredpatchesmaker.com" target="_blank"
					class="flex items-center">

					<div class="flex items-center mr-2">
						<span class="exc mr-1">Excellent</span>
						<img src="{{asset('images/reviewsbank.svg')}}" alt="rating" title="rating" width="91"
							height="21" class="px-2" loading="eager">
						<p class="text-sm new-hover">4.9</p>
					</div>

					<div class="flex items-end text-sm ">
						<img 
                        src="{{asset('images/reviewsBank.webp')}}" 
                        srcset="
                            {{asset('images/reviewsBank.webp')}} 1x,
                            {{asset('images/reviewsBank.webp')}} 2x,
                            {{asset('images/reviewsBank.webp')}} 3x
                        "
                        width="45" 
                        height="22" 
                        alt="Reviewsbank" 
                        loading="eager">

						<span class="rev ml-1">Reviews Bank</span>
					</div>
				</a>
			</div>

			<!-- Right: Contact + Social + Button -->
			<div class="flex flex-col lg:flex-row items-center gap-2 lg:gap-4">

				<!-- Phone + WhatsApp -->
				<div class="flex items-center gap-4">
					<!-- Phone -->
					<div class="text-white text-sm hover:text-red-500 flex items-center gap-2">
						<svg xmlns="http://www.w3.org/2000/svg" width="16px" height="16px" fill="white"
							class=" inline-block" viewBox="0 0 482.6 482.6">
							<path
								d="M98.339 320.8c47.6 56.9 104.9 101.7 170.3 133.4 24.9 11.8 58.2 25.8 95.3 28.2 2.3.1 4.5.2 6.8.2 24.9 0 44.9-8.6 61.2-26.3.1-.1.3-.3.4-.5 5.8-7 12.4-13.3 19.3-20 4.7-4.5 9.5-9.2 14.1-14 21.3-22.2 21.3-50.4-.2-71.9l-60.1-60.1c-10.2-10.6-22.4-16.2-35.2-16.2-12.8 0-25.1 5.6-35.6 16.1l-35.8 35.8c-3.3-1.9-6.7-3.6-9.9-5.2-4-2-7.7-3.9-11-6-32.6-20.7-62.2-47.7-90.5-82.4-14.3-18.1-23.9-33.3-30.6-48.8 9.4-8.5 18.2-17.4 26.7-26.1 3-3.1 6.1-6.2 9.2-9.3 10.8-10.8 16.6-23.3 16.6-36s-5.7-25.2-16.6-36l-29.8-29.8c-3.5-3.5-6.8-6.9-10.2-10.4-6.6-6.8-13.5-13.8-20.3-20.1-10.3-10.1-22.4-15.4-35.2-15.4-12.7 0-24.9 5.3-35.6 15.5l-37.4 37.4c-13.6 13.6-21.3 30.1-22.9 49.2-1.9 23.9 2.5 49.3 13.9 80 17.5 47.5 43.9 91.6 83.1 138.7zm-72.6-216.6c1.2-13.3 6.3-24.4 15.9-34l37.2-37.2c5.8-5.6 12.2-8.5 18.4-8.5 6.1 0 12.3 2.9 18 8.7 6.7 6.2 13 12.7 19.8 19.6 3.4 3.5 6.9 7 10.4 10.6l29.8 29.8c6.2 6.2 9.4 12.5 9.4 18.7s-3.2 12.5-9.4 18.7c-3.1 3.1-6.2 6.3-9.3 9.4-9.3 9.4-18 18.3-27.6 26.8l-.5.5c-8.3 8.3-7 16.2-5 22.2.1.3.2.5.3.8 7.7 18.5 18.4 36.1 35.1 57.1 30 37 61.6 65.7 96.4 87.8 4.3 2.8 8.9 5 13.2 7.2 4 2 7.7 3.9 11 6 .4.2.7.4 1.1.6 3.3 1.7 6.5 2.5 9.7 2.5 8 0 13.2-5.1 14.9-6.8l37.4-37.4c5.8-5.8 12.1-8.9 18.3-8.9 7.6 0 13.8 4.7 17.7 8.9l60.3 60.2c12 12 11.9 25-.3 37.7-4.2 4.5-8.6 8.8-13.3 13.3-7 6.8-14.3 13.8-20.9 21.7-11.5 12.4-25.2 18.2-42.9 18.2-1.7 0-3.5-.1-5.2-.2-32.8-2.1-63.3-14.9-86.2-25.8-62.2-30.1-116.8-72.8-162.1-127-37.3-44.9-62.4-86.7-79-131.5-10.3-27.5-14.2-49.6-12.6-69.7z"
								data-original="#000000"></path>
						</svg>
						<a href="tel:+17867723266" target="_blank">+1 786-772-3266</a>
					</div>

					<!-- WhatsApp -->
					<div class="text-white text-sm hover:text-red-500 flex items-center gap-2">
						<svg xmlns="http://www.w3.org/2000/svg" width="16px" height="16px" fill="white"
							class="margin_mobile ml-3 inline-block" viewBox="0 0 448 512">
							<path
								d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7 .9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z">
							</path>
						</svg>
						<a href="https://api.whatsapp.com/send?phone=12243385225" target="_blank">+1 224-338-5225</a>
					</div>
				</div>

				<!-- Social Icons -->
				<div class="flex items-center gap-3">
					<!-- Facebook -->
					<a href="https://www.facebook.com/embroideredpatchesmaker/" aria-label="Facebook"
						class="hover:fill-red-500">
						<span class="[&>svg]:h-4 [&>svg]:w-4 icon-white hover:fill-red-500"> <svg
								xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
								<path
									d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5 16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0 129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z" />
							</svg>
					</a>
					<!-- Instagram -->
					<a href="https://www.instagram.com/embroideredpatchesmaker/" aria-label="Instagram"
						class="hover:fill-red-500">
						<span class="[&>svg]:h-4 [&>svg]:w-4 icon-white hover:fill-red-500"> <svg
								xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
								<path
									d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z" />
							</svg> </span>
					</a>
					<!-- Pinterest -->
					<a href="https://www.pinterest.com/embroideredpatchesmaker/" aria-label="Pinterest"
						class="hover:fill-red-500">
						<span class="[&>svg]:h-4 [&>svg]:w-4 icon-white hover:fill-red-500"> <svg
								xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512">
								<path
									d="M496 256c0 137-111 248-248 248-25.6 0-50.2-3.9-73.4-11.1 10.1-16.5 25.2-43.5 30.8-65 3-11.6 15.4-59 15.4-59 8.1 15.4 31.7 28.5 56.8 28.5 74.8 0 128.7-68.8 128.7-154.3 0-81.9-66.9-143.2-152.9-143.2-107 0-163.9 71.8-163.9 150.1 0 36.4 19.4 81.7 50.3 96.1 4.7 2.2 7.2 1.2 8.3-3.3 .8-3.4 5-20.3 6.9-28.1 .6-2.5 .3-4.7-1.7-7.1-10.1-12.5-18.3-35.3-18.3-56.6 0-54.7 41.4-107.6 112-107.6 60.9 0 103.6 41.5 103.6 100.9 0 67.1-33.9 113.6-78 113.6-24.3 0-42.6-20.1-36.7-44.8 7-29.5 20.5-61.3 20.5-82.6 0-19-10.2-34.9-31.4-34.9-24.9 0-44.9 25.7-44.9 60.2 0 22 7.4 36.8 7.4 36.8s-24.5 103.8-29 123.2c-5 21.4-3 51.6-.9 71.2C65.4 450.9 0 361.1 0 256 0 119 111 8 248 8s248 111 248 248z" />
							</svg> </span>
					</a>
				</div>
                <div class="ml-3">
                    <!-- Free Quote Button -->
    				<a href="{{route('get-quote')}}" class="text-white free-quote-btn px-4 py-2 text-sm hover:bg-red-500 flex items-center justify-center">
    					Free Instant Quote
    				</a>
                </div>
			
			</div>
			
		</div>
<header class='font-[sans-serif] min-h-[60px] sticky top-0 z-50'>
	<div class="  bg-white shadow-md">
		
        <div class="sticky top-0 left-0 w-full z-20 bg-white">
		<div class='flex flex-wrap items-center justify-evenly px-4 sm:px-2 bg-white lg:gap-y-4 gap-y-6 gap-x-4'>
			<a href="{{url('/')}}">
				<img src="{{asset('images/embroidered-patches-maker-logo.webp')}}" class="lg:block md:block hidden" loading="eager" alt="Embroidered Patches Maker Logo"
					title="Embroidered Patches Maker Logo" width="176" height="91" class="" />
				<img src="{{asset('images/embroidered-patches-maker-logo.webp')}}" class="lg:hidden md:hidden block py-2" loading="eager"
					alt="Embroidered Patches Maker Logo" title="Embroidered Patches Maker Logo" width="150" height="91" class="" />

			</a>
			<div class='flex items-center max-sm:ml-auto lg:order-1'>

				<button id="toggle" class='lg:hidden ml-7' aria-label="toggle">
					<svg class="w-7 h-7" fill="#000000" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
						<path fill-rule="evenodd"
							d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
							clip-rule="evenodd"></path>
					</svg>
				</button>
			</div>
			<ul id="collapseMenu"
				class='lg:!flex lg:space-x-10 max-lg:space-y-2 max-lg:hidden max-lg:w-full max-lg:my-4'>
				<li class='max-lg:border-b max-lg:py-2 relative'>
					<a href='{{url(' /')}}' class='text-black  block text-[15px] font-bold hover:text-red-500'>Home</a>
				</li>
				<li class='max-lg:border-b max-lg:py-2 relative '>
					<a href="{{ route('about-us') }}"
						class='text-black  block text-[15px] font-bold hover:text-red-500'>About Us</a>
				</li>

				<li class="max-lg:border-b max-lg:py-2 relative li-padding dropdown">
					<div class="relative group" bis_skin_checked="1">
						<div class="text-color flex items-center mobile-dropdown-toggle  justify-between w-full" bis_skin_checked="1">
							<span class="pr-1">
								<a href="#"
									class="hover:text-red-500 text-black block text-[15px] font-bold">Services</a>
							</span>
							<span>
								<svg class="fill-black h-4 w-4 transform group-hover:-rotate-180 transition duration-150 ease-in-out"
									xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
									<path
										d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z">
									</path>
								</svg>
							</span>
						</div>

						<ul
							class="services-dropdown mt-2 lg:opacity-0 right-4 group-hover:opacity-100 lg:group-hover:block bg-gray-50 shadow-md dark:bg-dark-lite transition duration-300 z-20 transform scale-0 group-hover:scale-100 absolute ease-in-out origin-top w-[180px] lg:w-[200px]">

							<!-- First 10 Services -->
							<li class="text-left px-2 cursor-pointer lg:block">
                                <a href="{{ route('iron-patches') }}" class="hover:text-red-500 py-2 block w-full h-full">Iron On Patches</a>
                            </li>

							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('custom-hat-patches') }}" class="hover:text-red-500 py-2 block w-full h-full">Hat Patches</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('pvc-patches') }}" class="hover:text-red-500 py-2 block w-full h-full">PVC Patches</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('military-patches') }}" class="hover:text-red-500 py-2 block w-full h-full">Military
									Patches</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('uniform-patches') }}" class="hover:text-red-500 py-2 block w-full h-full">Uniform Patches</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('name-patches') }}" class="hover:text-red-500 py-2 block w-full h-full">Name Patches</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('jacket-patches') }}" class="hover:text-red-500 py-2 block w-full h-full">Jacket Patches</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('logo-patches') }}" class="hover:text-red-500 block py-2 w-full h-full">Logo Patches</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('velcro-patches') }}" class="hover:text-red-500 py-2 block w-full h-full">Velcro Patches</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('morale-patches') }}" class="hover:text-red-500 py-2 block w-full h-full">Morale Patches</a>
							</li>

							<!-- More Services Submenu -->
							<li class="text-left relative px-2 py-1 lg:block group">
								<button class="w-full text-left flex items-center outline-none focus:outline-none">
									<span class="py-2 pr-1 flex-1 font-semibold text-sm"
										style="font-size: 13px !important;">More Services</span>
									<span class="mr-auto">
										<svg class="fill-current h-4 w-4 text-color transition duration-150 ease-in-out"
											xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
											<path
												d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z">
											</path>
										</svg>
									</span>
								</button>

								<ul
									class="services-dropdown text-black absolute left-full -top-[10rem] mt-0 ml-2 w-[200px] bg-gray-50 shadow-md z-20 transition duration-300 ease-in-out opacity-0 group-hover:opacity-100 group-hover:block hidden lg:block">
									<li class="text-left px-2 cursor-pointer lg:block">
										<a href="{{ route('police-patches') }}" class="hover:text-red-500 py-2 block w-full h-full">Police
											Patches</a>
									</li>
									<li class="text-left px-2 cursor-pointer lg:block">
										<a href="{{ route('soccer-patches') }}" class="hover:text-red-500 py-2 block w-full h-full">Soccer
											Patches</a>
									</li>
									<li class="text-left px-2 cursor-pointer lg:block">
										<a href="{{ route('motorcycle-patches') }}"
											class="hover:text-red-500 py-2 block w-full h-full">Motorcycle Patches</a>
									</li>
									<li class="text-left px-2 cursor-pointer lg:block">
										<a href="{{ route('fire-department-patches') }}" class="hover:text-red-500 py-2 block w-full h-full">Fire
											Department </a>
									</li>
									<li class="text-left px-2 cursor-pointer lg:block">
										<a href="{{ route('business-patches') }}" class="hover:text-red-500 py-2 block w-full h-full">Business
											Patches</a>
									</li>
									<li class="text-left px-2 cursor-pointer lg:block">
										<a href="{{ route('vector-art') }}" class="hover:text-red-500 py-2 block w-full h-full">Vector Art</a>
									</li>
								</ul>
							</li>
						</ul>
					</div>
				</li>
				<li class="max-lg:border-b max-lg:py-2 relative li-padding dropdown">
					<div class="relative group" bis_skin_checked="1">
						<div class="text-color flex items-center justify-between w-full" bis_skin_checked="1">
							<span class="pr-1">
								<a href="#"
									class="hover:text-red-500 text-black block text-[15px] font-bold">Digitizing</a>
							</span>
							<span>
								<svg class="fill-black h-4 w-4 transform group-hover:-rotate-180 transition duration-150 ease-in-out"
									xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
									<path
										d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z">
									</path>
								</svg>
							</span>
						</div>

						<ul
							class="services-dropdown mt-2 lg:opacity-0 right-4 group-hover:opacity-100 lg:group-hover:block bg-gray-50 shadow-md dark:bg-dark-lite transition duration-300 z-20 transform scale-0 group-hover:scale-100 absolute ease-in-out origin-top w-[180px] lg:w-[200px]">

							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('logo-digitizing') }}" class="hover:text-red-500 py-2 block w-full h-full">Logo Digitizing</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('cap-digitizing') }}" class="hover:text-red-500 py-2 block w-full h-full">Cap Digitizing</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('puff-digitizing') }}" class="hover:text-red-500 py-2 block w-full h-full">3D Puff
									Digitizing</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('chenille-digitizing') }}" class="hover:text-red-500 py-2 block w-full h-full">Chenille
									Digitizing</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('applique-digitizing') }}" class="hover:text-red-500 py-2 block w-full h-full">Applique
									Digitizing</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('jacket-back-digitizing') }}" class="hover:text-red-500 py-2 block w-full h-full">Jacket Back
									Digitizing</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('vector-artwork-conversion') }}" class="hover:text-red-500 py-2 block w-full h-full">Vector
									Artwork Conversion</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('tshirt-embroidery-digitizing') }}" class="hover:text-red-500 py-2 block w-full h-full">T-Shirt
									Embroidery Digitizing</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('sleeve-digitizing') }}" class="hover:text-red-500 py-2 block w-full h-full">Sleeve
									Digitizing</a>
							</li>
						</ul>
					</div>
				</li>

				<li class="max-lg:border-b max-lg:py-2 relative li-padding dropdown">
					<div class="relative group">
						<div class="text-color flex items-center justify-between w-full">
							<span class="pr-1">
								<a href="#" class="hover:text-red-500 text-black block text-[15px] font-bold">Labels</a>
							</span>
							<span>
								<svg class="fill-black h-4 w-4 transform group-hover:-rotate-180 transition duration-150 ease-in-out"
									xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
									<path
										d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z">
									</path>
								</svg>
							</span>
						</div>

						<ul
							class="services-dropdown mt-2 lg:opacity-0 right-4 group-hover:opacity-100 lg:group-hover:block bg-gray-50 shadow-md dark:bg-dark-lite transition duration-300 z-20 transform scale-0 group-hover:scale-100 absolute ease-in-out origin-top w-[180px] lg:w-[200px]">

							<!-- Main Label Pages -->
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('clothing-labels') }}" class="hover:text-red-500 py-2 block w-full h-full">Clothing Labels</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('woven-labels') }}" class="hover:text-red-500 py-2 block w-full h-full">Woven Labels</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('woven-cotton-labels') }}" class="hover:text-red-500 py-2 block w-full h-full">Woven Cotton
									Labels</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('satin-woven-labels') }}" class="hover:text-red-500 py-2 block w-full h-full">Satin Woven
									Labels</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('printed-satin-labels') }}" class="hover:text-red-500 py-2 block w-full h-full">Printed Satin
									Labels</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('screen-printed-labels') }}" class="hover:text-red-500 py-2 block w-full h-full">Screen Printed
									Labels</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('cotton-labels') }}" class="hover:text-red-500 py-2 block w-full h-full">Cotton Labels</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('dye-sublimation-labels') }}" class="hover:text-red-500 py-2 block w-full h-full">Dye
									Sublimation Labels</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('tyvek-labels') }}" class="hover:text-red-500 py-2 block w-full h-full">Tyvek Labels</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('tpu-labels') }}" class="hover:text-red-500 py-2 block w-full h-full">TPU Labels</a>
							</li>

							<!-- More Labels Submenu -->
							<li class="text-left relative px-2 py-1 lg:block group">
								<button class="w-full text-left flex items-center outline-none focus:outline-none">
									<span class="py-2 pr-1 flex-1 font-semibold text-sm"
										style="font-size: 13px !important;">More Labels</span>
									<span class="mr-auto">
										<svg class="fill-current h-4 w-4 text-color transition duration-150 ease-in-out"
											xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
											<path
												d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z">
											</path>
										</svg>
									</span>
								</button>

								<ul
									class="services-dropdown text-black absolute left-full -top-[15rem] mt-0 ml-2 w-[200px] bg-gray-50 shadow-md z-20 transition duration-300 ease-in-out opacity-0 group-hover:opacity-100 group-hover:block hidden lg:block">
									<li class="text-left px-2 cursor-pointer lg:block">
										<a href="{{ route('heat-transfer-labels') }}" class="hover:text-red-500 py-2 block w-full h-full">Heat
											Transfer Labels</a>
									</li>
									<li class="text-left px-2 cursor-pointer lg:block">
										<a href="{{ route('woven-ribbon') }}" class="hover:text-red-500 py-2 block w-full h-full">Woven
											Ribbon</a>
									</li>
									<li class="text-left px-2 cursor-pointer lg:block">
										<a href="{{ route('stock-woven-labels') }}" class="hover:text-red-500 py-2 block w-full h-full">Stock
											Woven Labels</a>
									</li>
									<li class="text-left px-2 cursor-pointer lg:block">
										<a href="{{ route('raised-silicone-labels') }}"
											class="hover:text-red-500 py-2 block w-full h-full">Raised Silicone Labels</a>
									</li>
								</ul>
							</li>
						</ul>
					</div>
				</li>

				<li class="max-lg:border-b max-lg:py-2 relative li-padding dropdown">
					<div class="relative group">
						<div class="text-color flex items-center justify-between w-full">
							<span class="pr-1">
								<a href="#" class="hover:text-red-500 text-black block text-[15px] font-bold">Hang
									Tags</a>
							</span>
							<span>
								<svg class="fill-black h-4 w-4 transform group-hover:-rotate-180 transition duration-150 ease-in-out"
									xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
									<path
										d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z">
									</path>
								</svg>
							</span>
						</div>

						<ul
							class="services-dropdown mt-2 lg:opacity-0 right-4 group-hover:opacity-100 lg:group-hover:block bg-gray-50 shadow-md dark:bg-dark-lite transition duration-300 z-20 transform scale-0 group-hover:scale-100 absolute ease-in-out origin-top w-[180px] lg:w-[200px]">

							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('cardstock-hang-tags') }}" class="hover:text-red-500 py-2 block w-full h-full">Cardstock Hang
									Tags</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('exclusive-hang-tags') }}" class="hover:text-red-500 py-2 block w-full h-full">Exclusive Hang
									Tags</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('hang-tag-string') }}" class="hover:text-red-500 py-2 block w-full h-full">Hang Tag String</a>
							</li>
						</ul>
					</div>
				</li>

				<li class="max-lg:border-b max-lg:py-2 relative li-padding dropdown">
					<div class="relative group">
						<div class="text-color flex items-center justify-between w-full">
							<span class="pr-1">
								<a href="#" class="hover:text-red-500 text-black block text-[15px] font-bold">Pins</a>
							</span>
							<span>
								<svg class="fill-black h-4 w-4 transform group-hover:-rotate-180 transition duration-150 ease-in-out"
									xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
									<path
										d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z">
									</path>
								</svg>
							</span>
						</div>

						<ul
							class="services-dropdown mt-2 lg:opacity-0 right-4 group-hover:opacity-100 lg:group-hover:block bg-gray-50 shadow-md dark:bg-dark-lite transition duration-300 z-20 transform scale-0 group-hover:scale-100 absolute ease-in-out origin-top w-[180px] lg:w-[200px]">

							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('hard-enamel-pins') }}" class="hover:text-red-500 py-2 block w-full h-full">Hard Enamel
									Pins</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('soft-enamel-pins') }}" class="hover:text-red-500 py-2 block w-full h-full">Soft Enamel
									Pins</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('die-struck-pins') }}" class="hover:text-red-500 py-2 block w-full h-full">Die Struck Pins</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('printed-metal-pins') }}" class="hover:text-red-500 py-2 block w-full h-full">Printed Metal
									Pins</a>
							</li>
							<li class="text-left px-2 cursor-pointer lg:block">
								<a href="{{ route('safety-pins') }}" class="hover:text-red-500 py-2 block w-full h-full">Safety Pins</a>
							</li>
						</ul>
					</div>
				</li>




				<li class='max-lg:border-b max-lg:py-2 relative'>
					<a href="{{route('reviews') }}"
						class='text-black  block text-[15px] font-bold hover:text-red-500'>Reviews</a>
				</li>
				<!--<li class='max-lg:border-b max-lg:py-2 relative'>-->
				<!--	<a href="{{route('blogs') }}"-->
				<!--		class='text-black  block text-[15px] font-bold hover:text-red-500'>Blogs</a>-->
				<!--</li>-->

				<li class='max-lg:border-b max-lg:py-2 relative'>
					<a href="{{ route('contact-us') }}"
						class='text-black  block text-[15px] font-bold hover:text-red-500'>Contact Us</a>
				</li>
				<li class='max-lg:border-b max-lg:py-2 relative '>
					<a href="{{ route('login') }}"
						class='text-black  flex gap-1 text-[15px] font-bold hover:text-red-500'>
						<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
							viewBox="0 0 640 640">
							<path
								d="M416 160L480 160C497.7 160 512 174.3 512 192L512 448C512 465.7 497.7 480 480 480L416 480C398.3 480 384 494.3 384 512C384 529.7 398.3 544 416 544L480 544C533 544 576 501 576 448L576 192C576 139 533 96 480 96L416 96C398.3 96 384 110.3 384 128C384 145.7 398.3 160 416 160zM406.6 342.6C419.1 330.1 419.1 309.8 406.6 297.3L278.6 169.3C266.1 156.8 245.8 156.8 233.3 169.3C220.8 181.8 220.8 202.1 233.3 214.6L306.7 288L96 288C78.3 288 64 302.3 64 320C64 337.7 78.3 352 96 352L306.7 352L233.3 425.4C220.8 437.9 220.8 458.2 233.3 470.7C245.8 483.2 266.1 483.2 278.6 470.7L406.6 342.7z">
							</path>
						</svg>Login</a>
				</li>
				
			</ul>
		
		</div>
		</div>
</header>
<script>
document.addEventListener("DOMContentLoaded", function() {

    const dropdowns = document.querySelectorAll(".dropdown > .relative > .text-color");

    dropdowns.forEach(drop => {
        drop.addEventListener("click", function(e) {
            e.preventDefault();

            let parentLi = drop.closest(".dropdown") || drop.closest("li");
            let submenu = parentLi ? parentLi.querySelector(".services-dropdown") : null;
            if (!submenu) return;

            if (submenu.classList.contains("lg:block")) {
                submenu.classList.remove("lg:block");
                submenu.style.opacity = 0;
                submenu.style.transform = "scale(0)";
            } else {
                document.querySelectorAll(".dropdown .services-dropdown").forEach(dd => {
                    dd.classList.remove("lg:block");
                    dd.style.opacity = 0;
                    dd.style.transform = "scale(0)";
                });

                submenu.classList.add("lg:block");
                submenu.style.opacity = 1;
                submenu.style.transform = "scale(1)";
            }
        });
    });
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll("li > button").forEach(btn => {
        btn.addEventListener("click", function (e) {

            const parentLi = btn.closest("li");
            const submenu = parentLi.querySelector(".services-dropdown");
            if (!submenu) return;

            e.preventDefault();
            e.stopPropagation();

            if (submenu.classList.contains("lg:block")) {
                submenu.classList.remove("lg:block");
                submenu.style.opacity = 0;
                submenu.style.transform = "scale(0)";
            } else {
                submenu.classList.add("lg:block");
                submenu.style.opacity = 1;
                submenu.style.transform = "scale(1)";
            }
        });
    });

});
</script>

