@extends('include.main')

@section('title', 'Contact Embroidered Patches Maker – We’re Here to Help You')
@section('description', "Get in touch with Embroidered Patches Maker for expert guidance, design support, and free quotes on custom embroidered patch orders.")
@section('canonical', config('app.url') .Request::path())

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
.contact-btn{
    background: linear-gradient(251deg, var(--color-primary), var(--color-secondary));
    border-radius: 0.5rem;
    font-size: 16px;
    padding: 9px 40px;
    border: 2px solid #ffffff;
}
.contact-btn:hover{
    background: white;
    border: 2px solid var(--color-primary) !important;
    color: var(--color-primary) !important;
}
.contact-form input,textarea {
    border: 1px solid #003448;
    border-radius: 0.5rem !important;
    box-shadow: 0px 3px 4px 1px #003448;
}
.text-green-700 {
    color: rgb(21 128 61);
}
.bg-green-100 {
    background-color: rgb(220 252 231);
}
.border-green-400 {
    border-color: rgb(74 222 128);
}
.cursor-not-allowed {
    cursor: not-allowed;
}
.iti {
    position: relative;
    display: grid !important;
}
.sidebar-contact {
    position: fixed;
    top: 25%;
    right: -864px; /* Keeps form hidden initially */
    
}
.contact-form{
    background: #003448;
    padding: 1.5rem;
}
</style>
   <div class="mx-auto w-full px-5 py-6 xl:w-5/6">
	<div class=" form-styling contact-form">
        <div class="text-center">
            <h1 class="text-4xl text-white font-semibold">Contact Us</h1>
            <span class=""></span>
            @if (session('success') )
            <div class="bg-green-100 border text-center border-green-400 text-green-700 mx-10 py-3 mt-4 " >
                <strong class="font-bold">Success!</strong>
                <span class=" text-green-500"> {{ session('success') }}</span>
            </div>
            @else
                <p class="text-white">
                    We will get back to you asap!
                </p>
            @endif
            @if(session('error'))
                <div class="mx-auto lg:mx-8 bg-red-50  py-2 border border-red">
                    <p class="text-red-500 text-base">{{ session('error') }}</p>
                </div>
            @endif
            <span class=""></span>
        </div>
             <div class="mt-4">
                <div class="">
                    <form id="contact-form" action="{{ route('contact.store') }}" method="post">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10  text-white">
                            <div class="w-full">
                                <label for="name" class="form-label">
                                    Your Name
                                </label>
                                <input type="text" name="name" class="w-full form-border text-black form-item @error('name') error-field @enderror  py-2 px-2" placeholder="Enter your Name"
                                    value="{{ old('name', '') }}" />
                                @error('name')
                                    <span class="text-red-500">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="">
                                <label for="email" class="form-label">
                                    Your Email
                                </label>
                                <input type="text" name="email" class="w-full form-border text-black form-item @error('email') error-field @enderror  py-2 px-2" placeholder="Enter your Email"
                                    value="{{ old('email', '') }}" />
                                @error('email')
                                    <span class="text-red-500">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="w-full grid">
                                <label for="phone" class="form-label">
                                    Your Phone
                                </label>
                                <input type="text" id="phone" name="phone" class="w-full form-border text-black form-item @error('phone') error-field @enderror  py-2 px-2" placeholder=""
                                    value="{{ old('phone', '') }}" />
                                <div id="valid-msg" class="hidden font-bold text-black flex items-center">
                                    <span class="text-primary-one text-xl pt-2 ">
                                        <svg class="h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="48px" height="48px"><path fill="#c8e6c9" d="M44,24c0,11.045-8.955,20-20,20S4,35.045,4,24S12.955,4,24,4S44,12.955,44,24z"/><path fill="#4caf50" d="M34.586,14.586l-13.57,13.586l-5.602-5.586l-2.828,2.828l8.434,8.414l16.395-16.414L34.586,14.586z"/></svg>
                                    </span>
                                    <span class="pt-2">
                                        Valid Number
                                    </span>
                                </div>
                                <p id="error-msg" class="hidden text-red-500"></p>
                                    @error('phone')
                                        <span class="text-red-500">{{ $message }}</span>
                                    @enderror
                                <input type="hidden" name="phone" id="phone2" />
                            </div>
                            <div class="w-full">
                                <label for="subject" class="form-label">
                                    Your Subject
                                </label>
                                <input type="text" name="subject"
                                    class="form-border text-black  py-2 px-2 w-full form-item @error('subject') error-field @enderror" placeholder="Enter your Subject"
                                    value="{{ old('subject', '') }}" required/>
                                @error('subject')
                                    <span class="text-red-500">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="md:col-span-2 w-full">
                                <label for="subject" class="form-label">
                                    Your Message
                                </label>
                                <textarea name="detail" rows="2" class="form-border text-black  py-2 px-2 w-full form-item @error('detail') error-field @enderror h-28"
                                    placeholder="Type your details here..." required>{{ old('detail', '') }}</textarea>
                                @error('detail')
                                    <span class="text-red-500">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="w-full">
                            	<!-- Google Recaptcha -->
                            <input type="hidden" name="form_recaptcha" value="recaptcha">
                                    <div class="g-recaptcha" data-sitekey={{config('services.recaptcha.key')}}></div>
                            </div>
                            <div class="mx-auto md:col-span-2">
                                <button id="submit" type="submit" class="text-white contact-btn text-sm margin_mobile hover:bg-red-500 inline-block -lg bg-red-600 text-xs font-medium uppercase leading-normal text-white shadow-primary-3 transition duration-150 ease-in-out hover:bg-primary-accent-300 hover:shadow-primary-2 focus:bg-primary-accent-300 focus:shadow-primary-2 focus:outline-none focus:ring-0 active:bg-primary-600 active:shadow-primary-2 dark:shadow-black/30 dark:hover:shadow-dark-strong dark:focus:shadow-dark-strong dark:active:shadow-dark-strong cursor-not-allowed">
                                    Submit
                                </button>
                                
                            </div>
                        </div>
                    </form>
               
                </div>
             </div>
    
    </div>    
    </div>

@section('scripts')

 {{-- intl Tel Input JS --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
    <script>
        $(document).ready(function() {
            const phone = document.querySelector("#phone");
            var errorMsg = document.querySelector("#error-msg"),
                validMsg = document.querySelector("#valid-msg");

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

            var submit = $("#contact-form").find(":submit");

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

            $("#contact-form").submit(function () {
                const phoneNumber = phoneInput.getNumber(); // Full E.164 number, like +971503456789
                // alert(phoneNumber);
                $("#phone2").val(phoneNumber); // Set hidden input to full number
                $("#contact-form").find(":submit").attr("disabled", true);
                $("#submit").html("Submitting...");
                return true;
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
@endsection    
    

@endsection

