@extends('include.main')

@section('title', 'Registration')
@section('description', '')
@section('canonical', config('app.url') .'/'. Request::path())
@section('noindex')
    {{-- This section is used to trigger the noindex meta tag in the layout --}}
@endsection

@section('content')
<section class="mx-5">
    <div class="grid grid-cols-1 lg:grid-cols-3 mx-auto px-4 py-10">
        <div></div>
        <div class="panel">
            <form id="registration-form" action="{{ route('register') }}" method="POST"
                class="border-4 border-color-secondry shadow-md rounded-lg px-4 py-6 flex flex-col md:ml-auto w-full space-y-2 login-form ">
                @csrf
                <div class="bg-[#F6EDEE] py-2 px-5 rounded-t-lg text-white mb-3">
                    <p class="text-3xl text-center  font-semibold">
                        {{ trans('Register')?:'Register' }}
                    </p>
                </div>

                <div class="form-group row mb-3">
                    <div class="col-md-6">
                        <input id="name" type="text" placeholder="Name" class="input-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong class="text-red-400">{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row mb-3">
                    <div class="col-md-6">
                        <input id="email" type="email" placeholder="E-Mail Address" class="input-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong class="text-red-400">{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row mb-3">
                    <div class="col-md-6">
                        <input id="password" placeholder="Password" type="password" class="input-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong class="text-red-400">{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row mb-3">
                    <div class="col-md-6">
                        <input id="password-confirm" placeholder="Confirm Password" type="password" class="input-control" name="password_confirmation" required autocomplete="new-password">
                    </div>
                </div>

                <div class="form-group row mb-0 mt-3">
                    <div class="col-md-2 mt-3">
                        <button type="submit" id="submit" class="reg-btn btn-primary btn-block btn-flat text-white">
                            {{ __('Register') }}
                        </button>
                    </div>
                    
                    <div class="col-md-5 text-center mt-4 text-black">
                        <p class="small mb-0">Already have an account?
                            <a href="{{ route('login') }}" class="hover:text-red-500">Login</a>
                        </p>
                    </div>
                </div>

                
            </form>
        </div>
        <div></div>
    </div>
</section>

@endsection
@section('scripts')
    <script>
        const phone     = document.querySelector("#phone");
        var errorMsg    = document.querySelector("#error-msg"),
        validMsg        = document.querySelector("#valid-msg");

        // here, the index maps to the error code returned from getValidationError - see readme
        var errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];

        // initialise plugin
        const phoneInput = window.intlTelInput(phone, {
            preferredCountries: ["ae"],
            separateDialCode : true,
            dropdownContainer : document.body,
            customPlaceholder: function(selectedCountryPlaceholder, selectedCountryData) {
                return "e.g. " + selectedCountryPlaceholder;
            },
            initialCountry: "auto",
            geoIpLookup: function(callback) {
                $.get("https://ipinfo.io/102.177.124.0?token=1fb4fdd88d0fa0", function() {}, "jsonp").always(function(resp) {
                var countryCode = (resp && resp.country) ? resp.country : "ae";
                    // success(countryCode);
                    callback(countryCode);
                });
            },
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
        });

        var submit = $('#registration-form').find(':submit');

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
        phone.addEventListener('blur', function() {
            reset();
            if (phone.value.trim()) {
                if (phoneInput.isValidNumber()) {
                    validMsg.classList.remove("hidden");
                    submit.attr("disabled", false);
                    submit.removeClass("btn-disabled");
                } else {
                    phone.classList.add("error");
                    phone.classList.add("error-field");
                    var errorCode = phoneInput.getValidationError();
                    errorMsg.innerHTML = errorMap[errorCode];
                    
                    errorMsg.classList.remove("hidden");
                }
            }
        });

        // on keyup / change flag: reset
        phone.addEventListener('change', reset);
        phone.addEventListener('keyup', reset);

        $("#registration-form").submit(function() {
            $('#registration-form').find(':submit').attr("disabled", true);
            $('#submit').html("Submiting...");
            const phoneNumber = phoneInput.getNumber();
            $('#phone2').val(phoneNumber);
            return true;
        });

    </script>
@endsection
