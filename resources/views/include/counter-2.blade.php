 <style>
   . {
  display: block;
  margin-left: auto;
  margin-right: auto;

  /* Smooth transform animation on hover */
  transition: transform 0.3s ease;

  /* Pulse animation */
  animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

/* Zoom on hover */
.:hover {
  transform: scale(1.10);
}

/* Pulse keyframes */
@keyframes pulse {
  0%, 100% {
    opacity: 1;
  }

  50% {
    opacity: 0.8;
  }
}


 </style>
 
 <section class="cta-section py-12">
  <div class="max-w-7xl mx-auto px-4">
    <div class="flex flex-wrap justify-center">
      <div class="w-full md:w-10/12 mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-4 md:grid-cols-2 space-y-2 gap-6">
          
          <!-- Box 1 -->
          <div class="w-full sm:w-6 md:w-3 px-4">
            <div class="text-center space-y-2 mt-3">
            <img class=" transform transition-transform duration-300 hover:scale-110 animate-pulse mx-auto"
             src="{{asset('images/delivered.png')}}"
             alt="Customized Patches Created"
             title="Customized Patches Created"
             width="64px"
             height="64px"
             loading="lazy"
            />

              <div class="text-lg font-semibold">
                <span class="counter1 text-white">12,000</span><span class="text-white">+</span>
              </div>
              <p class="text-sm text-white">Patches Shipped</p>
            </div>
          </div>

          <!-- Box 2 -->
          <div class="w-full sm:w-6 md:w-3 px-4">
            <div class="text-center space-y-2">
              <img class=" transform transition-transform duration-300 hover:scale-110 animate-pulse mx-auto"
                src="{{asset('images/customers.png')}}"
                alt="Satisfied and Happy Clients"
                title="Satisfied and Happy Clients"
                width="64px"
                height="64px"
                class="mx-auto"
                loading="lazy"
              />
              <div class="text-lg font-semibold">
                <span class="counter2 text-white">99</span><span class="text-white">%</span>
              </div>
              <p class="text-sm text-white">Happy Customers</p>
            </div>
          </div>

          <!-- Box 3 -->
          <div class="w-full sm:w-6 md:w-3 px-4">
            <div class="text-center space-y-2">
              <img class=" transform transition-transform duration-300 hover:scale-110 animate-pulse mx-auto"
                src="{{asset('images/designer.png')}}"
                alt="Pro Designers"
                title="Pro Designers"
                width="64px"
                height="64px"
                class="mx-auto"
                loading="lazy"
              />
              <div class="text-lg font-semibold">
                <span class="counter3 text-white">95</span><span class="text-white">+</span>
              </div>
              <p class="text-sm text-white">Pro Digitizers</p>
            </div>
          </div>

          <!-- Box 4 -->
          <div class="w-full sm:w-6 md:w-3 px-4">
            <div class="text-center space-y-2">
              <img class=" transform transition-transform duration-300 hover:scale-110 animate-pulse mx-auto"
                src="{{asset('images/cs.png')}}"
                alt="Customer Support"
                title="Customer Support"
                width="64px"
                height="64px"
                class="mx-auto"
                loading="lazy"
              />
              <div class="text-lg font-semibold">
                <span class="counter4 text-white">24/7</span>
              </div>
              <p class="text-sm text-white">Customer Support</p>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>