@extends('include.main')

@section('title', 'About Embroidered Patches Maker – Quality You Can Trust')
@section('description', 'Discover how Embroidered Patches Maker became a trusted brand in crafting premium embroidered
patches known for creativity, quality, and precision.')
@section('canonical', config('app.url') . Request::path() )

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



<section class="text-black">
    <div class="px-7 container mx-auto py-8">
        <div class=" lg:mx-8">
            <h1 class="text-center pb-6 text-4xl font-semibold text-red-600">Explore about Embroidered Patches Maker – A
                Leading Provider of Quality Patches </h1>
            <p class="text-sm px-4 py-2">Embroidered Patches Maker is not a normal customised patches services provider.
                But it is one of the leading providers across USA. We have broken the marketplace with our top-class
                products. By using high-quality raw materials and staff, Embroidered Patches Maker took its place at the
                top and has become the leading source for every business.</p>

            <p class="text-sm px-4 py-2">"No minimum policy" is the most important and useful policy that we use. We
                provide factory-direct costs services to our clients, without needing them to order huge amounts. This
                platform is purely owned by USA and is operated by the state. Nevertheless, orders can be placed at any
                time since we provide 24/7 customer support.</p>
            <p class="text-sm px-4 py-2">We guarantee 100% customer satisfaction by providing top-notch customer service
                along with high-quality work. Clients can ask for unlimited revisions in the design until they are
                satisfied and this is what saves you money and builds trust.</p>
            <p class="text-sm px-4 py-2">The clients can easily track the progress of their patches being designed. So,
                that they can easily know what is going on with their designs and how it is being done which gives them
                a sense of relief and satisfaction.</p>
        </div>
    </div>
</section>

@endsection