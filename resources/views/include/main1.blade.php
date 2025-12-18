

<!DOCTYPE html>
<html lang="en" class="scroll-auto" style="overflow-x: hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <meta name="title" content="@yield('title')">
    <meta name="description" content="@yield('description')">
    <meta name="google-site-verification" content="avuH4gq5_j0o3l_xGV_8jOK8DSFFOD4YdfQ4HWgDGHA" />
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="@yield('canonical')" >
    <link rel="icon" type="image/x-icon" href="{{asset('images/favicon.png')}}">
    <link rel="stylesheet" href="{{asset('css/app-2.css')}}">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<script src="https://kit.fontawesome.com/ba08ce9de4.js" crossorigin="anonymous"></script>
	<script async="" src="https://www.google.com/recaptcha/api.js"></script>
    <link rel="stylesheet" href="{{asset('css/orderf4.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
   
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
   
	<style>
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

        .image_moblie {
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
        background: white;
        width: 140px;
        /* // box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2); */
        z-index: 1;
        }

        .dropdown-content a {
        font-weight: bold;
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

        .slick-prev:before,
        .slick-next:before {
        margin-left: -6px;
        font-family: 'slick';
        font-size: 30px;
        line-height: 1;
        opacity: .75;
        color: #02225d;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        }

        @media screen and (width:375px) {
        .image_margin {
            margin-left: -80px;
        }

        .slick-next:before {
            margin-left: -10px;
        }

        .mobile {

            width: 363px;
        }

        .margin_mobile {
            margin-left: 0;
        }
        }

        @media screen and (width:390px) {
        .image_margin {
            margin-left: -70px;
        }

        .slick-next:before {
            margin-left: -10px;
        }

        .mobile {

            width: 363px;
        }

        .margin_mobile {
            margin-left: 0;
        }
        }

        @media screen and (width:414px) {
        .image_margin {
            margin-left: -60px;
        }

        .slick-next:before {
            margin-left: -10px;
        }

        .mobile {

            width: 383px;
        }
        }

        @media screen and (width:430px) {
        .image_margin {
            margin-left: -50px;
        }

        .slick-next:before {
            margin-left: -10px;
        }

        }

        @media screen and (min-width:1024px) {
        /*.check22 {*/
        /*    margin-left: -31px;*/
        /*}*/

        /*.check {*/
        /*    margin-left: 25px;*/
        /*}*/
        }

        .iti {
            width: 100%;
        }
        
        .services-dropdown a {
        font-weight: 500 !important;
        padding: 7px 20px !important;
        font-size: smaller !important;
    }
    .services-dropdown {
        box-shadow: 0px 0px 5px 1px #CBC9C9;
        border: 1px solid #F3DFDF;
        position: absolute;
        background: white;
        color: #193038;
        z-index: 1;
        font-size: 14px !important;
        padding-left: 0 !important;
    }
    a {
    color: inherit !important;
}
                .sidebar-contact {
                position: fixed;
                top: 35%;
                right: -856px; /* Keeps form hidden initially */
                box-sizing: border-box;
                transition: 0.5s ease;
                z-index: 10;
                box-shadow: 0px 0px 6px 2px #f6a53f;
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
            .g-recaptcha {
    transform: scale(0.62);
    transform-origin: left;
}
            
            @media (max-width: 576px) {
                .sidebar-contact {
                    right: -100%; /* Ensure it’s fully hidden on small devices */
                    width: 100%; /* Full width for mobile */
                    height: 100%; /* Full height for mobile */
                    box-shadow: none;
                }
            
                .sidebar-contact.active {
                    right: 0;
                    width: 100%;
                    height: auto; /* Allows for dynamic height */
                    top: 35%;
                }
            
                .toggle-btn {
                    padding-bottom: 20px;
                    left: -80px;
                    top: 35%; /* Keeps the toggle centered */
                    transform: translateY(-50%) rotate(-90deg);
                }
            }
@media (min-width: 992px) {
    .col-lg-4 {
        flex: 0 0 auto;
        width: 32.333333%;
    }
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
        .f-bottom{
            padding-bottom: 0px !important;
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
	document.addEventListener("DOMContentLoaded", function () {
		const dropdownToggle = document.getElementById("dropdownToggle");
		const megaMenu = document.getElementById("megaMenu");

		// Function to detect if the device is mobile
		const isMobile = () => window.innerWidth <= 768;

		// Mobile: Toggle dropdown on click
		dropdownToggle.addEventListener("click", function (e) {
			e.preventDefault(); // Prevent default link behavior
			if (isMobile()) {
				// Toggle the 'hidden' class on megaMenu
				megaMenu.classList.toggle("hidden");
			}
		});

		// Close dropdown when clicking outside
		document.addEventListener("click", function (e) {
			if (!dropdownToggle.contains(e.target) && !megaMenu.contains(e.target)) {
				if (isMobile()) {
					megaMenu.classList.add("hidden");
				}
			}
		});
	});
</script>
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
<script>
        $(document).ready(function() {
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000); // 3000 milliseconds = 3 seconds
    });
</script>
@yield('scripts')

  <script type="text/javascript" src="{{ asset('js/owl.carousel.js') }}"></script>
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
    
     {{-- intl Tel Input JS --}}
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
    

@stack('free-instant-quote')

</body>
</html>
