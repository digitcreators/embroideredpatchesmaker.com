<!DOCTYPE html>
<html lang="en" class="scroll-auto" style="overflow-x: hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <meta name="title" content="@yield('title')">
    <meta name="description" content="@yield('description')">
    <link rel="canonical" href="@yield('canonical')" >
    <meta name="keywords" content="@yield('meta_keywords', '')">
    <meta name="google-site-verification" content="avuH4gq5_j0o3l_xGV_8jOK8DSFFOD4YdfQ4HWgDGHA" />
    @if(View::hasSection('noindex'))
        <meta name="robots" content="noindex, nofollow">
    @else
        <meta name="robots" content="index, follow">
    @endif
    <link rel="icon" type="image/x-icon" href="{{asset('images/favicon.png')}}">
    <link rel="preload" fetchpriority="high" as="image" href="https://embroideredpatchesmaker.com/public/images/home-page-img.webp">
    <link rel="preload" fetchpriority="high" as="image" href="https://embroideredpatchesmaker.com/public/images/logo-2.webp">
    <link rel="preload" fetchpriority="high" as="image" href="https://embroideredpatchesmaker.com/public/images/logo-2.webp">
    <link rel="stylesheet" href="{{asset('css/app-2.css')}}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
   
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-MV6S2GQQ');</script>
    <!-- End Google Tag Manager -->
    
    <meta name="DC.title" content="@yield('title')" />
    <meta name="geo.region" content="US" />
    <meta name="geo.position" content="39.78373;-100.445882" />
    <meta name="ICBM" content="39.78373, -100.445882" />
    
    
    <script type="application/ld+json">
    {
      "@context": "https://schema.org/",
      "@type": "WebSite",
      "name": "@yield('title')",
      "url": "@yield('canonical')",
      "potentialAction": {
        "@type": "SearchAction",
        "target": "{search_term_string}",
        "query-input": "required name=search_term_string"
      }
    }
    </script>

    @yield('schema-script')
    
    <script type="application/ld+json">
    {
      "@context": "https://schema.org/", 
      "@type": "Product", 
      "name": "@yield('title')",
      "image": "@yield('heroBackgroundImage')",
      "description": "@yield('description')",
      "brand": {
        "@type": "Brand",
        "name": "Embroidered Patches Maker"
      },
      "offers": {
        "@type": "Offer",
        "url": "",
        "priceCurrency": "USD",
        "price": "",
        "availability": "https://schema.org/InStock",
        "itemCondition": "https://schema.org/NewCondition"
      },
      "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "4.9",
        "ratingCount": "92534"
      }
    }
    </script>
    <script>
        // Asynchronously load Bootstrap CSS
        var slickLink = document.createElement('link');
        slickLink.rel = 'stylesheet';
        slickLink.href = 'https://cdn.jsdelivr.net/gh/kenwheeler/slick@1.8.1/slick/slick-theme.css';
        document.head.appendChild(slickLink);
        
        var slickcssLink = document.createElement('link');
        slickcssLink.rel = 'stylesheet';
        slickcssLink.href = 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css';
        document.head.appendChild(slickcssLink);
        
        var intlTelInputCSS = document.createElement('link');
        intlTelInputCSS.rel = 'stylesheet';
        intlTelInputCSS.href = 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css';
        document.head.appendChild(intlTelInputCSS);
        
        var aosLink = document.createElement("link");
        aosLink.rel = "stylesheet";
        aosLink.href = "https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css";
        document.head.appendChild(aosLink);
        
    </script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script rel="preload" as="script" src="https://www.google.com/recaptcha/api.js"></script>
	<style>
	.iti {
        width: 100%;
    }
    /*free instant qoute*/
    	    .g-recaptcha {
                transform: scale(0.62); /* Adjust the scale as needed */
                transform-origin: left; /* Keep the reCAPTCHA centered while scaling */
            }
            
            @media (max-width: 768px) {
                .g-recaptcha {
                    transform: scale(0.7); /* Further adjust for smaller screens */
                }
            }
            .text-red-400 {
                color: #d52b1e;
            }
            .slider {
                width: 100%;
                margin: 50px auto;
            }
        
            .slick-slide {
              margin: 0px 20px;
            }
        
            .slick-slide img {
              width: 55%;
            }
        
            .slick-prev:before,
            .slick-next:before {
              color: black;
            }
        
            .slick-slide {
              transition: all ease-in-out .3s;
              /* opacity: .2; */
            }

            .image_moblie{
                scale: 1.3;
                margin-left: 22px
            }
            .dropdown {
              position: relative;
              display: inline-block;
            }
        
            .dropdown-content {
              display: none;
              position: absolute;
              background:white;
              width: 140px;
             /* // box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2); */
              z-index: 1;
        
            }
        
            .dropdown-content a {
              font-weight:bold;
              color: black;
              padding: 4px 7px;
              font-size: smaller;
              text-decoration: none;
              display: block;
            }
        
            .dropdown-content a:hover {
                background: #ed3a34;
                color: white;
            }
        
            .dropdown:hover .dropdown-content {
              display: block;
            }
        
            .dropdown:hover .dropbtn {
              background-color: #3e8e41;
            }
        .slick-prev:before, .slick-next:before {
            margin-left: -6px;
            font-family: 'slick';
            font-size: 30px;
            line-height: 1;
            opacity: .75;
            color: #193038;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .order a button{
            text-transform: capitalize;
            border: 2px solid;
        }
        .order a button:hover{
            background: #02225d;
            color: white;
            transition: all 0.3s ease-in-out;
        }
        @media screen and (width:375px){
           
            .slick-next:before{
            margin-left: -10px;
        }
        .mobile{
        
            width:363px;
        }
        .margin_mobile{
            margin-left: 0;
        }
        }
        @media screen and (width:390px)
        {
            
            .slick-next:before{
                margin-left: -10px;
            }
            
            .mobile{
                width:363px;
            }
            
            .margin_mobile{
                margin-left: 0;
            }
        }
        @media screen and (width:414px){
            
            .slick-next:before{
                margin-left: -10px;
            }
            .mobile{
                width:383px;
            }
        }
        @media screen and (width:430px){
        
    
        .slick-next:before{
            margin-left: -10px;
        }
        
        }
        
        .form-styling select, .form-styling input{
            background: white;
        }
        
        .steps-box{
            /*border: 1px solid;*/
            width: 90px; 
            height: 90px; 
            margin-top: -45px;
            background: #02225d;
        }

        .flex.items-center.border.bg-white.rounded-l-md.p-2 {
            border: 1px solid #C1BFBF;
        }
        .box-section {
            box-shadow: 1px 1px 4px 3px #e9d3d6;
            padding-right: 15px;
            padding-bottom: 15px;
            padding-left: 15px;
            border-radius: 10px;
            border: 1px solid #d51e1e1c;
            background: #d8dde6ad;
        }
        .hover_color:hover{
            fill:rgb(213 43 30 );
            border-color:red !important;
            color:rgb(213 43 30 );
        }
        .img_wh{
            width:60% !important;
            height:128px;
        }
        .slider {
          width: 100%;
          margin: 50px auto;
        }
        
        .slick-slide {
          margin: 0px 20px;
        }
        
        
        .slick-prev:before,
        .slick-next:before {
          color: black;
        }
        .slick-slide {
          transition: all ease-in-out .3s;
        }
        .image_moblie{
          scale: 1.3;
          margin-left: 22px
        }
        .dropdown {
            position: relative;
            display: inline-block;
        }
        .dropdown-content {
            box-shadow: 0px 0px 5px 1px #CBC9C9;
            border: 1px solid #F3DFDF;
            display: none;
            position: absolute;
            background: white;
            width: 170px;
            z-index: 1;
        }
        .dropdown-content a {
            font-weight: lighter;
            color: black;
            padding: 7px 20px;
            font-size: smaller;
            text-decoration: none;
            display: block;
        }
        .dropdown-content a:hover {
            background: #ed3a34;
            color: white;
        }
        
        .dropdown:hover .dropdown-content {
          display: block;
        }
        
        .dropdown:hover .dropbtn {
          background-color: #3e8e41;
        }
        .slick-prev, .slick-next {
            font-size: 0;
            line-height: 0;
            position: absolute;
            top: 42%;
            display: block;
            width: 40px;
            height: 40px;
            padding: 0;
            -webkit-transform: translate(0, -50%);
            -ms-transform: translate(0, -50%);
            transform: translate(0, -50%);
            cursor: pointer;
            color: #02225d;
            border: none;
            outline: none;
            background: transparent;
            border-radius: 100%;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1111;
        }
        .slick-prev:before, .slick-next:before {
            margin-left: -16px;
            font-family: 'slick';
            font-size: 30px;
            line-height: 1;
            opacity: .75;
            color: #193038;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        @media screen and (width:375px){
          .mobile{
              width:363px;
          }
          .margin_mobile{
              margin-left: 0;
          }
        }
        @media (max-width: 539px) {

            .slick-prev:before {
                margin-left: 6px !important;
            }
            .slick-next:before{
                margin-left: -10px;
            }
        
            .slick-slide img {
                width: 50%;
            }
        }
        @media screen and (width:390px){
          .mobile{
            width:363px;
          }
          .margin_mobile{
            margin-left: 0;
          }
        }
        @media screen and (width:414px){
          .mobile{
            width:383px;
          }
        }
        @media screen and (width:430px){
        
        
        }
        @media screen and (min-width:1024px){
          .img_wh{
              width:100% !important;
          }
        }

		.owl-theme .owl-dots .owl-dot.active span,
		.owl-theme .owl-dots .owl-dot:hover span {
			background-color: #02225d;
		}

		.owl-theme .owl-dots .owl-dot span {
			background-color: transparent;
			border: 1px solid #02225d;
		}


		.slick-prev:before,
		.slick-next:before {
			font-family: 'slick';
			font-size: 30px;
			line-height: 1;
			opacity: .75;
			color: #02225d;
			-webkit-font-smoothing: antialiased;
			-moz-osx-font-smoothing: grayscale;
		}

		@media screen and (min-width: 770px) {

			.div-image {
				width: 768px;
				margin-right: 10px
			}
		}

		@media screen and (width:375px) {

			.slick-next:before {
				margin-left: -10px;
			}
		}

		@media screen and (width:390px) {

			.slick-next:before {
				margin-left: -10px;
			}
		}

		@media screen and (width:414px) {

			.slick-next:before {
				margin-left: -10px;
			}
		}

		@media screen and (width:430px) {

			.slick-next:before {
				margin-left: -30px;
			}
		}
    	@media screen and (width:820px) {
    	    .slick-prev:before{
    	        margin-left:10px;
    	    }
    	    .slick-next:before{
    	        margin-left:-30px;
    	    }
    	}
    	@media screen and (width:768px) {
    	    .slick-prev:before{
    	        margin-left:10px;
    	    }
    	    .slick-next:before{
    	        margin-left:-30px;
    	    }
    	}
		.owl-stage-outer {
			padding-top: 20px;
			padding-bottom: 20px;
		}

		.owl-carousel .owl-item img {
			padding-top: 1rem;
			padding-bottom: 1rem;
			max-width: 70%;
			margin: auto;

		}

		@media (min-width: 768px) {
            .md\:text-2xl {
                font-size: 1.7rem !important;
                line-height: 2rem;
            }
        }
        @media (min-width: 1024px) {
            .lg\:text-2xl {
                font-size: 1.7rem !important;
                line-height: 2rem;
            }
        }
        /*featured testimonial*/
        
        .featured .swiper {
          width: 100%;
          height: 100%;
        }
    
        .featured .swiper-slide {
          text-align: center;
          font-size: 18px;
          display: flex;
          justify-content: center;
          align-items: center;
        }
    
        .featured .swiper-slide img {
          display: block;
          object-fit: cover;
        }
        .swiper-button-next, .swiper-button-prev {
            color: #dc2626;
            --swiper-navigation-size: 27px;
            font-weight: bold;
        }
        .review .swiper-button-prev:after, .review .swiper-rtl .swiper-button-next:after {
            margin-left: -15px;
        }
        .review .swiper-button-lock {
            display: block;
        }
        .back-to-top {
            position: fixed !important;
            background: var(--color-primary) !important;
            justify-content: center !important;
            align-items: center !important;
            bottom: -17px !important;
            /*left:10%;*/
            right: 90px !important;
            width: 100px !important;
            height: 100px !important;
            color: #fff !important;
            text-align: center !important;
            text-decoration: none !important;
            border-radius: 50% !important;
            /*opacity: 0;*/
            -webkit-transform: scale(0.3) !important;
            -ms-transform: scale(0.3) !important;
            transform: scale(0.3) !important;
            box-shadow: 4px 4px 10px rgba(0, 0, 0, 0.2) !important;
            z-index: 9 !important;
            -webkit-transition: all .3s !important;
            transition: all .3s !important;
        }
            .btn-box {
            margin-top: 1em;
            border-radius: 12px;
            border: 2px solid;
            background: #bd1010;
            color: white;
            font-size: 18px;
        }
        .btn-box:hover{
            background: #02225d;
            color: white;
            border: 2px solid;
            transition: all 0.3s ease-in-out;
                }
            @media screen and (min-device-width: 1000px) {
                .btn-box{
                border-radius: 12px;
                border: 2px solid;
                background: #bd1010;
                color: white;
                font-size: 18px;
                }
            }
              .reviews{
                align-items: center;
                margin-left: 15px;
            }
            
            .sidebar-contact {
                position: fixed;
                top: 25%;
                right: -856px; /* Keeps form hidden initially */
                box-sizing: border-box;
                transition: 0.5s ease;
                z-index: 10;
                box-shadow: 0px 0px 6px 2px var(--color-secondary);
            }
            
            .sidebar-contact.active {
                right: 0; /* Brings the form into view */
                width: 45%; /* Adjust width as needed */
            }
            
            .toggle-btn {
                position: absolute;
                text-align: center;
                cursor: pointer;
                border: 3px solid white;
                background: linear-gradient(to top, var(--color-primary), var(--color-secondary));
                top: 50%;
                left: -87px;
                border-radius: 5px;
                font-size: 20px;
                font-weight: bold;
                background-color: #f9ae41;
                color: white;
                padding: 1px 10px;
                line-height: 32px;
                transform: rotate(-90deg);
                transition: 0.3s ease; /* Smoother animation for toggle */
            }
            
            @media (max-width: 576px) {
                .sidebar-contact {
                    right: -97%; /* Ensure it’s fully hidden on small devices */
                    width: 100%; /* Full width for mobile */
                    height: 100%; /* Full height for mobile */
                    box-shadow: none;
                }
            
                .sidebar-contact.active {
                    right: 0;
                    width: 98%;
                    height: auto; /* Allows for dynamic height */
                    top: 35%;
                }
            
                .toggle-btn {
                    padding-bottom: 2px;
                    left: -67px;
                    top: 35%; /* Keeps the toggle centered */
                    transform: translateY(-50%) rotate(-90deg);
                }
               
            }


            .text-yellow-500{
                color: #f9ae41;
            }
            @media (max-width: 767px) {
            
            .w-1\/3 {
                width: 100%;
            }
        }
             @media (max-width: 767px) {
                 .mob-margins {
                margin-left: 0px !important;
                margin-top: 0px !important;
            }
            }
            
        @media only screen and (min-width: 600px) and (max-width: 1024px) {
            .heading h2{
            padding-left: 6.75rem;
            padding-right: 4.75rem;
        }
        .mob-margins {
                        margin-left: 0px !important;
            }
        }
        @media (max-width: 576px) {
            .banner {
            background-repeat: no-repeat !important;
            background-position: left !important;
        }
        }
        .iti--separate-dial-code .iti__selected-dial-code {
            margin-left: 6px;
            color: #313845;
        }
        .sticky {
          position: sticky;
          font-family: system-ui;
        }
        @media (max-width: 767px) {
  .slide-content {
    top: 42% !important;
    padding: 30px 37px !important;
  }

  .carousel .carousel-item {
    width: 343px;
  }
}

@media only screen and (max-width: 414px) and (-webkit-min-device-pixel-ratio: 2) {
  .free-features .box {
    padding: 21px;
    width: auto !important;
  }
}
.slide-content {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  background: rgba(0, 0, 0, 0.7);
  color: #fff;
  padding: 20px 25px;
  text-align: center;
  display: flex;
  flex-direction: column;
  justify-content: center;
  min-height: 140px; /* ensures consistent height */
}

.slide-content p {
  font-size: 13px !important;
  line-height: 1.5;
  margin-top: 8px;
}

.slide-content h4, 
.slide-content strong,
.slide-content span {
  font-weight: 600;
  font-size: 20px;
  margin-bottom: 6px;
}

.carousel .carousel-item{
    opacity: 1 !important;
}
  .second-last-sec h2 {
    font-size: 32px;
    font-weight: 600;
    line-height: 1.25;
  }  
 @media (max-width: 767px) {
  .second-last-sec {
    background: #e6b45b;
    height: auto;
    padding-bottom: 3rem;
  }
}  

@media only screen 
  and (min-device-width: 768px) 
  and (max-device-width: 1024px) 
  and (orientation: portrait),
only screen 
  and (min-device-width: 768px) 
  and (max-device-width: 1366px) 
  and (orientation: landscape) 
  and (-webkit-min-device-pixel-ratio: 1.5) {
    
  .sidebar-contact.sidebar-contact.active {
    right: 0 !important;
    width: 77% !important;
    padding: 0 !important;
  }
  .sidebar-contact {
    position: fixed;
    top: 25%;
    right: -894px;
}
}
/* Nest Hub: 1024 x 600 */
@media only screen 
  and (max-width: 1024px)
  and (max-height: 600px)
  and (min-width: 1024px)
  and (min-height: 600px) {

  .sidebar-contact {
    position: fixed;
    top: 25%;
    right: -854px !important;
  }
}

/* Nest Hub Max: 1280 x 800 */
@media only screen 
  and (max-width: 1280px)
  and (max-height: 800px)
  and (min-width: 1280px)
  and (min-height: 800px) {

  .sidebar-contact {
    position: fixed;
    top: 25%;
    right: -854px !important;
  }
}

.text-primary{
    color: var(--color-primary);
}
.text-secondary{
    color: var(--color-secondary);
}

	</style>

</head>
<body style="overflow-x: hidden">
    
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MV6S2GQQ"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    
    
    <a href="#main-wrapper" id="back-to-top" class="back-to-top" style="display: none;">
        <svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 2L4 10H9V22H15V10H20L12 2Z" fill="currentColor"/>
        </svg>
    </a>

    @include('include.header')
    @yield('content')
    @include('include.footer')


<script>

	var toggleBtn = document.getElementById('toggle');
	var collapseMenu = document.getElementById('collapseMenu');

	function handleClick() {
	  if (collapseMenu.style.display === 'block') {
		collapseMenu.style.display = 'none';
	  } else {
		collapseMenu.style.display = 'block';
	  }
	}

	toggleBtn.addEventListener('click', handleClick);
  </script>



<script type="text/javascript" src="{{ asset('js/jquery.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/slick.min.js') }}"></script>

<script>
	$(document).ready(function(){
        $('.items').slick({
            dots: false,
            infinite: true,
            speed: 1000,
            autoplay: false,
            autoplaySpeed: 2000,
            slidesToShow: 2,
            slidesToScroll: 2,
            responsive: [
                {
                breakpoint: 1024,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 2,
                    infinite: true,
                    dots: true
                    }
                },
                {
                breakpoint: 600,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1
                    }
                },
                {
                breakpoint: 480,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1
                    }
                }
            ]
        });
        $('.responsive').slick({
        dots: false,
        infinite: true,
        speed: 300,
        slidesToShow: 4,
        slidesToScroll: 4,
        responsive: [
            {
            breakpoint: 1024,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 2,
                infinite: true,
                dots: false
            }
            },
            {
            breakpoint: 600,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 2,
                infinite: true,
            }
            },
            {
            breakpoint: 480,
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1,
                infinite: true,
            }
            }
        ]
        });
        // featured slider
        
        $('.featuredSlider').slick({
            dots: false,
            infinite: true,
            arrows:true,
            // speed: 1000,
            autoplay: true,
            // autoplaySpeed: 2000,
            slidesToShow: 4,
            slidesToScroll: 3,
            responsive: [
                {
                breakpoint: 1024,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 2,
                    infinite: true,
                    dots: true
                    }
                },
                {
                breakpoint: 600,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1
                    }
                },
                {
                breakpoint: 480,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1
                    }
                }
            ]
        });
    });

</script>
   
    <script>
        
       $(document).ready(function(){
          $('.toggle-btn').click(function(){
            $('.sidebar-contact').toggleClass('active')
            $('.toggle-btn').toggleClass('active')
          })
        });
 
        $(document).ready(function() {
            setTimeout(function() {
                $('.alert').fadeOut('slow');
            }, 3000); // 3000 milliseconds = 3 seconds
        });
        document.querySelectorAll('details').forEach(detail => {
            detail.addEventListener('toggle', function() {
                if (this.open) {
                    document.querySelectorAll('details').forEach(otherDetail => {
                        if (otherDetail !== this) {
                            otherDetail.open = false;
                        }
                    });
                }
            });
        });
        
        document.addEventListener("DOMContentLoaded", function() {
            var offset = 500;
            var backToTop = document.getElementById('back-to-top');
    
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > offset) {
                    backToTop.style.display = 'flex';
                } else {
                    backToTop.style.display = 'none';
                }
            });
    
            backToTop.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({top: 0, behavior: 'smooth'});
            });
        });
    </script>

 <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
    <script>
        $(document).ready(function() {
            const phone = document.querySelector("#phoneNo");
            var errorMsg = document.querySelector("#error-msgs"),
                validMsg = document.querySelector("#valid-msgs");

            // here, the index maps to the error code returned from getValidationError - see readme
            var errorMap = [
                "Invalid number",
                "Invalid country code",
                "Too short",
                "Too long",
                "Invalid number",
            ];

            // initialise plugin
            const phoneInput = window.intlTelInput(phone, {
                preferredCountries: ["us"],
                separateDialCode: true,
                dropdownContainer: document.body,
                customPlaceholder: function(
                    selectedCountryPlaceholder,
                    selectedCountryData
                ) {
                    return "e.g. " + selectedCountryPlaceholder;
                },
                initialCountry: "us",
                geoIpLookup: function(callback) {
                    $.get(
                        "https://ipinfo.io/103.244.175.33?token=1fb4fdd88d0fa0",
                        function() {},
                        "jsonp"
                    ).always(function(resp) {
                        var countryCode =
                            resp && resp.country ? resp.country : "us";
                        // success(countryCode);
                        callback(countryCode);
                    });
                },
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
            });

            var submit = $("#order_form2").find(":submit");
            var reset = function() {
                phone.classList.remove("error");
                phone.classList.remove("error-field");
                errorMsg.innerHTML = "";
                errorMsg.classList.add("hidden");
                validMsg.classList.add("hidden");
                submit.attr("disabled", true);
                submit.addClass("btn-disabled");
            };

            // on blur: validate
            phone.addEventListener("blur", function() {
                reset();
                if (phone.value.trim()) {
                    if (phoneInput.isValidNumber()) {
                        validMsg.classList.remove("hidden");
                        submit.attr("disabled", false);
                        submit.removeClass("btn-disabled");
                        submit.removeClass("cursor-not-allowed");
                    } else {
                        submit.addClass("cursor-not-allowed");
                        phone.classList.add("error");
                        phone.classList.add("error-field");
                        var errorCode = phoneInput.getValidationError();
                        errorMsg.innerHTML = errorMap[errorCode];
                        errorMsg.classList.remove("hidden");
                    }
                }
            });

            // on keyup / change flag: reset
            phone.addEventListener("change", reset);
            phone.addEventListener("keyup", reset);

            $("#order_form2").submit(function() {
                $("#order_form2").find(":submit").attr("disabled", true);
                $("#submit").html("Submiting...");
                const phoneNumber = phoneInput.getNumber();
                $("#phoneNo2").val(phoneNumber);
                return true;
            });
        });
    </script>

    
        @stack('free-instant-quote')
        @stack('service-script')
        @stack('reviews')
    @yield('scripts')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script>
      $(document).ready(function(){
        $('.carousel').carousel({
          padding: 200
        });
        autoplay();
        function autoplay() {
          $('.carousel').carousel('next');
          setTimeout(autoplay, 5500);
        }
      });
    </script>
<script>
  AOS.init({
    duration: 1000,
    once: true
  });
</script>
<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/693a8dd12a271419893a1a2b/1jc6bjv9c';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
   
</body>
</html>
