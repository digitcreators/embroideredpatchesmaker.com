<div class="sidebar-contact lg:px-0 px-5 mx-5">
                <div class="toggle-btn">Get a Quote</div>
                <div class="form-styling bg-[#F3F3F3] w-full px-5 py-4">
                  <div class="contact">
    @if (session('success'))
        <div id="success-alert" class="alert alert-success text-center text-green-800 border bg-green-100 py-2 px-2 font-bold">
            {{ session('success') }}
        </div>
    @endif
	<form id="order_form" class="text-sm" action="{{ route('order') }}"
		method="POST" enctype="multipart/form-data">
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
						class="w-full border-none focus:border-none focus:ring-0 focus:outline-none"
						id="width" name="width" placeholder="Width in inch">
					<span class="text-gray-500">
						<i class="fa-solid fa-text-width"></i>
					</span>
				</div>
				<!-- Height -->
				<div class="form-border flex items-center border bg-white rounded-l-md p-2">
					<input type="number"
						class="w-full border-none focus:border-none focus:ring-0 focus:outline-none"
						id="height" name="height" placeholder="Height in inch">
					<span class="text-gray-500">
						<i class="fa-solid fa-text-height"></i>
					</span>
				</div>
			</div>

			<div class="form-border text-sm flex items-center border bg-white rounded-l-md p-2">
				<select name="patch_type" id="service"
					class="w-full border-none focus:border-none focus:ring-0 focus:outline-none"
					aria-label="Service" required>
					<option value="">Select Patch Type</option>
					<option value="Embroidered Patches">Embroidered Patches</option>
					<option value="Chenille Patches">Chenille Patches</option>
					<option value="PVC Patches">PVC Patches</option>
					<option value="Back Patches">Back Patches</option>
					<option value="Woven Label Patches">Woven Label Patches</option>
					<option value="Leather Jacket Patches">Leather Jacket Patches</option>
					<option value="Printed Patches">Printed Patches</option>
					<option value="Sports Patches">Sports Patches</option>
					<option value="Bullion Patches">Bullion Patches</option>
					<option value="Biker Back Patches">Biker Back Patches</option>
					<option value="Biker Leather Vests">Biker Leather Vests</option>
					<option value="Jacket Patches">Jacket Patches</option>
					<option value="Logo Patches">Logo Patches</option>
					<option value="Morale Patches">Morale Patches</option>
					<option value="Cotton Patches">Cotton Patches</option>
					<option value="Military Patches">Military Patches</option>
					<option value="Velcro Patches">Velcro Patches</option>
					<option value="Stick on Clothing Label">Stick on Clothing Label</option>
					<option value="Sew on Patches">Sew on Patches</option>
					<option value="Keychain Patches">Keychain Patches</option>
					<option value="Flag Patches">Flag Patches</option>
					<option value="Iron Patches">Iron Patches</option>
					<option value="Custom Hat Patches">Custom Hat Patches</option>
					<option value="Chenille Letter Patches">Chenille Letter Patches</option>
					<option value="Label Patches">Label Patches</option>
					<option value="Leather Jacket Patches">Leather Jacket Patches</option>
					<option value="Denim Jacket Patches">Denim Jacket Patches</option>
					<option value="Letterman Jacket Patches">Letterman Jacket Patches</option>
					<option value="Airsoft Patches">Airsoft Patches</option>
					<option value="Sequin Patches">Sequin Patches</option>
					<option value="Police Patches">Police Patches</option>
					<option value="EMS Patches">EMS Patches</option>
					<option value="Fire Department Patches">Fire Department Patches</option>
					<option value="Funny Patches">Funny Patches</option>
					<option value="Tactical Patches">Tactical Patches</option>
					<option value="Uniform Patches">Uniform Patches</option>
					<option value="Name Patches">Name Patches</option>
					<option value="Martial Arts Patches">Martial Arts Patches</option>
					<option value="Other Type">Other Type</option>
					<!-- Add remaining options here -->
				</select>
				<span class="text-gray-500">
					<i class="fa-solid fa-tools"></i>
				</span>
			</div>

			<!-- Type -->
			<div class="form-border flex items-center border bg-white rounded-l-md p-2">
				<select name="backing" id="type"
					class="w-full border-none focus:border-none focus:ring-0 focus:outline-none"
					aria-label="Type" required>
				    <option value="">Select Backing Type</option>
                    <option value="Heat Seal">Heat Seal</option>
                    <option value="Non-Woven">Non-Woven</option>
                    <option value="Velcro Hook & Loop">Velcro Hook & Loop</option>
                    <option value="Plastic">Plastic</option>
                    <option value="Sew On">Sew On</option>
                    <option value="Peel & Stick">Peel & Stick</option>
				</select>
				<span class="text-gray-500">
					<i class="fa-solid fa-tape"></i>
				</span>
			</div>

			<!-- Quantity -->
			<div class="form-border flex items-center border bg-white rounded-l-md p-2">
				<select name="border_type" id="type"
					class="w-full border-none focus:border-none focus:ring-0 focus:outline-none"
					aria-label="Type" required>
				    <option value="">Select Border Type</option>
                    <option value="Merrow">Merrow</option>
                    <option value="Satin">Satin</option>
                    <option value="Laser Cut">Laser Cut</option>
				</select>
				<span class="text-gray-500">
					<i class="fa-solid fa-tape"></i>
				</span>
			</div>
		</div>

		<!-- Remaining fields -->
		<div class="grid grid-cols-2 md:grid-cols-2 gap-4 mt-4">
			<!-- Quantity -->
			<div class="form-border flex items-center border bg-white rounded-l-md p-2">
				<input type="text"
					class="w-full border-none focus:border-none focus:ring-0 focus:outline-none"
					id="quantity" name="quantity" placeholder="Quantity">
				<span class="text-gray-500">
					<i class="fa-solid fa-stopwatch-20"></i>
				</span>
			</div>

			<!-- Full Name -->
			<div class="form-border flex items-center border bg-white rounded-l-md p-2">
				<input type="text"
					class="w-full border-none focus:border-none focus:ring-0 focus:outline-none"
					id="name" name="name" placeholder="Full Name" required>
				<span class="text-gray-500">
					<i class="fa-solid fa-user"></i>
				</span>
			</div>
		</div>

		<!-- Full Name and Email -->
		<div class="grid grid-cols-2 md:grid-cols-2 gap-4 mt-4">
			<!-- Email -->
			<div class="form-border flex items-center border bg-white rounded-l-md p-2">
				<input type="email"
					class="w-full border-none focus:border-none focus:ring-0 focus:outline-none"
					id="email" name="email" placeholder="Your Email" required>
				<span class="text-gray-500">
					<i class="fa-solid fa-envelope"></i>
				</span>
			</div>

			<!-- Phone Number -->
			<div class="form-border flex bg-white items-center border rounded-l-md p-2">
				<input type="number" class="w-full border-none focus:border-none focus:ring-0 focus:outline-none" id="phone" name="phone" placeholder="Phone Number" required>
				<span class="text-gray-500">
					<i class="fa-solid fa-phone fa-flip-horizontal"></i>
				</span>
			</div>
            <div id="valid-msg" class="hidden font-bold text-black flex items-center">
                <span class="text-primary-one text-xl pt-2 ">
                    <svg class="h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="48px" height="48px"><path fill="#c8e6c9" d="M44,24c0,11.045-8.955,20-20,20S4,35.045,4,24S12.955,4,24,4S44,12.955,44,24z"/><path fill="#4caf50" d="M34.586,14.586l-13.57,13.586l-5.602-5.586l-2.828,2.828l8.434,8.414l16.395-16.414L34.586,14.586z"/></svg>
                </span>
                <span class="pt-2">
                    Valid Number
                </span>
            </div>
            <p id="hide" class="hidden"></p>
            <p id="error-msg" class="hidden text-red-500"></p>
                @error('phone')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            <input type="hidden" name="phone" id="phone2" />
		</div>


		<!--<div class="form-border flex items-center border rounded-l-md mt-4 bg-white p-2">-->
		<!--	<textarea class="w-full border-none focus:border-none focus:ring-0 focus:outline-none"-->
		<!--		aria-label="Your Message" name="details" id="details" rows="3" maxlength="1500"-->
		<!--		required></textarea>-->
		<!--	<span class="text-gray-500">-->
		<!--		<i class="fa-solid fa-edit"></i>-->
		<!--	</span>-->
		<!--</div>-->

		<!-- Attachments -->
		<!--<div class="mt-0">-->
		<!--	<div class="p-2">-->
		<!--		<label for="uploads" class="block text-sm font-medium text-gray-700">Attachments:</label>-->
		<!--		<input type="file" id="uploads" name="file[]" multiple class="w-full">-->
		<!--		<small class="text-yellow-600">You can use <kbd>ctrl</kbd> (cmd) to select multiple files</small>-->
		<!--		<ul id="fileList" class="fa-ul mt-2"></ul>-->
		<!--	</div>-->
		<!--</div>-->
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
                preferredCountries: ["gb"],
                separateDialCode: true,
                dropdownContainer: document.body,
                customPlaceholder: function(
                    selectedCountryPlaceholder,
                    selectedCountryData
                ) {
                    return "e.g. " + selectedCountryPlaceholder;
                },
                initialCountry: "gb",
                geoIpLookup: function(callback) {
                    $.get(
                        "https://ipinfo.io/103.244.175.33?token=1fb4fdd88d0fa0",
                        function() {},
                        "jsonp"
                    ).always(function(resp) {
                        var countryCode =
                            resp && resp.country ? resp.country : "gb";
                        // success(countryCode);
                        callback(countryCode);
                    });
                },
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
            });

            var submit = $("#order_form").find(":submit");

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

            $("#order_form").submit(function() {
                $("#order_form").find(":submit").attr("disabled", true);
                $("#submit").html("Submiting...");
                const phoneNumber = phoneInput.getNumber();
                $("#phone2").val(phoneNumber);
                return true;
            });
        });
    </script>
@endsection