@extends('include.main')
@section('title' , 'Customer Reviews – Trusted Feedback on Embroidered Patches Maker')
@section('description', "Read customer reviews about Embroidered Patches Maker and see why clients trust our embroidery services for lasting quality and design.")
@section('canonical', config('app.url') .Request::path())

@section('content')

<style>
  .reviews {
    border-top: 4px solid var(--color-primary) !important;
    border-bottom: 4px solid var(--color-primary) !important;
    border-left: 0.5px solid var(--color-primary) !important;
    border-right: 0.5px solid var(--color-primary) !important;
    border-radius: 0.5rem;
    box-shadow: 7px -5px 9px -7px var(--color-primary);
  }

  .mr-3 {
    margin-right: 1.75rem;
  }

  .w-50 {
    width: 50% !important;
  }

  .border-red-300 {
    --tw-border-opacity: 1;
    border-color: var(--color-secondary);
  }
</style>
<section class="mx-auto px-4 sm:px-6 lg:px-20 py-10">
  <h1 class="text-center text-red-600 font-semibold pb-6 text-4xl ">
    Success Stories of Our Buyers
  </h1>

  <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    <!-- Card -->
    <div class="reviews bg-white rounded-lg shadow-sm text-center p-6 hover:shadow-md transition duration-300">
      <div class="mb-4">
        <p class="text-black text-sm">
          “I was surprised by the quality of the bespoke iron-on patches I placed for my company. They were easily
          attached by a home iron and remained in place after several washes. Loved them!”
        </p>
      </div>
      <hr class="w-50 mx-auto my-4 border-red-300">
      <h5 class="font-semibold text-gray-900">Jackson</h5>
      <ul class="flex justify-center mt-2 space-x-1 text-secondary">
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
      </ul>
    </div>

    <div class="reviews bg-white rounded-lg shadow-sm text-center p-6 hover:shadow-md transition duration-300">
      <div class="mb-4">
        <p class="text-black text-sm">
          "I was amazed by how our school team caps looked. The team assisted with the design and ensured every aspect was accurate and clean. The youngsters adored them!”
        </p>
      </div>
      <hr class="w-50 mx-auto my-4 border-red-300">
      <h5 class="font-semibold text-gray-900">Robert</h5>
      <ul class="flex justify-center mt-2 space-x-1 text-secondary">
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
      </ul>
    </div>

    <div class="reviews bg-white rounded-lg shadow-sm text-center p-6 hover:shadow-md transition duration-300">
      <div class="mb-4">
        <p class="text-black text-sm">
          “Our police department needed patches for a memorial, and to my surprise, the team did a great job. The patches were delivered on time and are exactly as I wanted them to be. Superb services!”
        </p>
      </div>
      <hr class="w-50 mx-auto my-4 border-red-300">
      <h5 class="font-semibold text-gray-900">Captain Parker</h5>
      <ul class="flex justify-center mt-2 space-x-1 text-secondary">
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
      </ul>
    </div>

    <div class="reviews bg-white rounded-lg shadow-sm text-center p-6 hover:shadow-md transition duration-300">
      <div class="mb-4">
        <p class="text-black text-sm">
          “I have been a regular customer of Embroidered Patches Maker. I am always satisfied with the work they deliver and was especially impressed with the business name patches I received from them recently. The finishing was flawless, and my team loved it.”
        </p>
      </div>
      <hr class="w-50 mx-auto my-4 border-red-300">
      <h5 class="font-semibold text-gray-900">Tony Shelby</h5>
      <ul class="flex justify-center mt-2 space-x-1 text-secondary">
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
      </ul>
    </div>

    <div class="reviews bg-white rounded-lg shadow-sm text-center p-6 hover:shadow-md transition duration-300">
      <div class="mb-4">
        <p class="text-black text-sm">
          "The team was really supportive! They helped me create something wonderful, even though I had only an idea and no design in mind. The patch completely transformed the appearance of my old jacket. Excellent service and quick delivery as well."
        </p>
      </div>
      <hr class="w-50 mx-auto my-4 border-red-300">
      <h5 class="font-semibold text-gray-900">Richard</h5>
      <ul class="flex justify-center mt-2 space-x-1 text-secondary">
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
      </ul>
    </div>

    <div class="reviews bg-white rounded-lg shadow-sm text-center p-6 hover:shadow-md transition duration-300">
      <div class="mb-4">
        <p class="text-black text-sm">
         “It was an absolute pleasure to work with the team. They were quick to understand what I was looking for and presented the best collections. Their pricing is reasonable and less expensive than the previous place I had them made. ”
        </p>
      </div>
      <hr class="w-50 mx-auto my-4 border-red-300">
      <h5 class="font-semibold text-gray-900">Philip Ross</h5>
      <ul class="flex justify-center mt-2 space-x-1 text-secondary">
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
      </ul>
    </div>

    <div class="reviews bg-white rounded-lg shadow-sm text-center p-6 hover:shadow-md transition duration-300">
      <div class="mb-4">
        <p class="text-black text-sm">
           "I found patches for my outdoor brand, and these PVC patches turned out to be just amazing. They maintained form and color despite mud, sunlight, and rain. They seem neat, strong, and really professional."
        </p>
      </div>
      <hr class="w-50 mx-auto my-4 border-red-300">
      <h5 class="font-semibold text-gray-900">Sophia</h5>
      <ul class="flex justify-center mt-2 space-x-1 text-secondary">
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
      </ul>
    </div>

    <div class="reviews bg-white rounded-lg shadow-sm text-center p-6 hover:shadow-md transition duration-300">
      <div class="mb-4">
        <p class="text-black text-sm">
          “For our cleaning team, we ordered bespoke uniform patches, which significantly changed the look of their clothing. The patches are neat, crisp, and simple to use. Very happy with the results!”
        </p>
      </div>
      <hr class="w-50 mx-auto my-4 border-red-300">
      <h5 class="font-semibold text-gray-900">Alice</h5>
      <ul class="flex justify-center mt-2 space-x-1 text-secondary">
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
      </ul>
    </div>

    <div class="reviews bg-white rounded-lg shadow-sm text-center p-6 hover:shadow-md transition duration-300">
      <div class="mb-4">
        <p class="text-black text-sm">
         "I ordered name patches for my entire team, and they exceeded my expectations! They have survived several washes and have not faded yet. Everyone keeps wondering where I got them!”
        </p>
      </div>
      <hr class="w-50 mx-auto my-4 border-red-300">
      <h5 class="font-semibold text-gray-900">Jake</h5>
      <ul class="flex justify-center mt-2 space-x-1 text-secondary">
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
      </ul>
    </div>

    <div class="reviews bg-white rounded-lg shadow-sm text-center p-6 hover:shadow-md transition duration-300">
      <div class="mb-4">
        <p class="text-black text-sm">
          “For our team’s 4th anniversary, we ordered custom soccer patches and were amazed by the quality. The colors were vivid, the stitching was flawless, and they withstood rain, sweat, and the sun. We will certainly order again!”
        </p>
      </div>
      <hr class="w-50 mx-auto my-4 border-red-300">
      <h5 class="font-semibold text-gray-900">Tomlinson</h5>
      <ul class="flex justify-center mt-2 space-x-1 text-secondary">
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
      </ul>
    </div>

    <div class="reviews bg-white rounded-lg shadow-sm text-center p-6 hover:shadow-md transition duration-300">
      <div class="mb-4">
        <p class="text-black text-sm">
         "Working with this platform for a great experience! They turned my rough ideas into perfect Velcro patches. Although simple to apply when necessary, the patches are tough. Good customer support and speedy delivery!”
        </p>
      </div>
      <hr class="w-50 mx-auto my-4 border-red-300">
      <h5 class="font-semibold text-gray-900">Hudson</h5>
      <ul class="flex justify-center mt-2 space-x-1 text-secondary">
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
      </ul>
    </div>

    <div class="reviews bg-white rounded-lg shadow-sm text-center p-6 hover:shadow-md transition duration-300">
      <div class="mb-4">
        <p class="text-black text-sm">
          “The team never fails to amaze me with exceptional work. I was looking for the best affordable vector art services, and they proved to be the most cost-effective service providers. They provided the work right on time and handled it exactly as I wanted.”
        </p>
      </div>
      <hr class="w-50 mx-auto my-4 border-red-300">
      <h5 class="font-semibold text-gray-900">Taylor George</h5>
      <ul class="flex justify-center mt-2 space-x-1 text-secondary">
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
      </ul>
    </div>

    <div class="reviews bg-white rounded-lg shadow-sm text-center p-6 hover:shadow-md transition duration-300">
      <div class="mb-4">
        <p class="text-black text-sm">
          “It was such a pleasant experience working with the team. The process was smooth, and I was kept updated with multiple mockups. They were very quick to work on my suggestions, and finally received my order, and it is exactly as I wanted.”
        </p>
      </div>
      <hr class="w-50 mx-auto my-4 border-red-300">
      <h5 class="font-semibold text-gray-900">William Crook</h5>
      <ul class="flex justify-center mt-2 space-x-1 text-secondary">
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
      </ul>
    </div>

    <div class="reviews bg-white rounded-lg shadow-sm text-center p-6 hover:shadow-md transition duration-300">
      <div class="mb-4">
        <p class="text-black text-sm">
          “My search for the best chenille embroidery digitizing website ended with Embroidered Patches Maker. They are truly amazing for always responding on time. They satisfied all my requirements and provided fast solutions. I would definitely work with them again.”
        </p>
      </div>
      <hr class="w-50 mx-auto my-4 border-red-300">
      <h5 class="font-semibold text-gray-900">Walter Mike</h5>
      <ul class="flex justify-center mt-2 space-x-1 text-secondary">
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
      </ul>
    </div>

    <div class="reviews bg-white rounded-lg shadow-sm text-center p-6 hover:shadow-md transition duration-300">
      <div class="mb-4">
        <p class="text-black text-sm">
          “I have been getting benefits from their services for a couple of years now, and the experience has been awesome. Embroidered Patches Maker is my go-to logo digitizing service company, as they offer the best pricing and ensure quality.”
        </p>
      </div>
      <hr class="w-50 mx-auto my-4 border-red-300">
      <h5 class="font-semibold text-gray-900">Willter Carter</h5>
      <ul class="flex justify-center mt-2 space-x-1 text-secondary">
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
      </ul>
    </div>

    <div class="reviews bg-white rounded-lg shadow-sm text-center p-6 hover:shadow-md transition duration-300">
      <div class="mb-4">
        <p class="text-black text-sm">
         "I shared a rough sketch and had no clue whether it would translate on a T-shirt, but they digitized it flawlessly! The stitches came out so neatly; it looked even better than I had expected. A super friendly team, too; they provide quick responses and helpful feedback.”
        </p>
      </div>
      <hr class="w-50 mx-auto my-4 border-red-300">
      <h5 class="font-semibold text-gray-900">Susan</h5>
      <ul class="flex justify-center mt-2 space-x-1 text-secondary">
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
      </ul>
    </div>

    <div class="reviews bg-white rounded-lg shadow-sm text-center p-6 hover:shadow-md transition duration-300">
      <div class="mb-4">
        <p class="text-black text-sm">
          “Highly professional staff that is always available for their customers. They never fail to impress me and handle each work with perfection. Their pricing is fair, and I would recommend them to anyone looking for the best quality solutions at affordable prices.”
        </p>
      </div>
      <hr class="w-50 mx-auto my-4 border-red-300">
      <h5 class="font-semibold text-gray-900">Sydney Thompson</h5>
      <ul class="flex justify-center mt-2 space-x-1 text-secondary">
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
      </ul>
    </div>

    <div class="reviews bg-white rounded-lg shadow-sm text-center p-6 hover:shadow-md transition duration-300">
      <div class="mb-4">
        <p class="text-black text-sm">
          “I sent in a thorough sketch, and they converted it into an immaculate embroidery file for the back of my jacket. Every line was clear, and the stitching was flawless. The process was really simple, and the quality was outstanding. Truly impressed!”
        </p>
      </div>
      <hr class="w-50 mx-auto my-4 border-red-300">
      <h5 class="font-semibold text-gray-900">Zac</h5>
      <ul class="flex justify-center mt-2 space-x-1 text-secondary">
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
      </ul>
    </div>

    <div class="reviews bg-white rounded-lg shadow-sm text-center p-6 hover:shadow-md transition duration-300">
      <div class="mb-4">
        <p class="text-black text-sm">
          "I'm really amazed at the quality of my digitized clothes tags. The details were exactly on point, and they look fantastic on all of our fabrics. The team was very kind and ensured everything was perfect. Great job!”
        </p>
      </div>
      <hr class="w-50 mx-auto my-4 border-red-300">
      <h5 class="font-semibold text-gray-900">Oliver</h5>
      <ul class="flex justify-center mt-2 space-x-1 text-secondary">
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
      </ul>
    </div>

    <div class="reviews bg-white rounded-lg shadow-sm text-center p-6 hover:shadow-md transition duration-300">
      <div class="mb-4">
        <p class="text-black text-sm">
          “These heat transfer labels were perfect for our outerwear line since we wanted a tagless solution. The quality is outstanding, even after many washings. The labels also feel really smooth on the skin. Incredible services!”
        </p>
      </div>
      <hr class="w-50 mx-auto my-4 border-red-300">
      <h5 class="font-semibold text-gray-900">Claire</h5>
      <ul class="flex justify-center mt-2 space-x-1 text-secondary">
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
      </ul>
    </div>

    <div class="reviews bg-white rounded-lg shadow-sm text-center p-6 hover:shadow-md transition duration-300">
      <div class="mb-4">
        <p class="text-black text-sm">
          “The team was excellent at assisting me in turning my design into TPU labels. The labels hold up well and do not irritate the skin. Plus, I appreciate their fast delivery and the promptness of their response.”
        </p>
      </div>
      <hr class="w-50 mx-auto my-4 border-red-300">
      <h5 class="font-semibold text-gray-900">Maya</h5>
      <ul class="flex justify-center mt-2 space-x-1 text-secondary">
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
        <li><i class="fas fa-star"></i></li>
      </ul>
    </div>

  </div>
</section>


</div>

</div>


@endsection