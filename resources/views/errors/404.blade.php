@extends('include.main')

@section('title', 'Woops! 404 Not Found')
@section('description', '')
@section('canonical', config('app.url') . Request::path() )



@section('content')
<style>
.text-red {
    color: #f20201;
    font-size: 8rem;
    font-weight: bold;
}
p.text-red {
    font-size: 1.5rem !important;
}
.text-blue{
    color: #003448;
}
</style>

    <section class="container mx-auto pb-10 px-4">
        <div class="bg-primary-one h-24">
            <h1 class="text-red text-7xl md:text-9xl text-center font-black">
                    4 <span class="text-blue ">0</span> 4
            </h1>
    
            <p class="text-red text-xl text-center font-black">
                    Page <span class="text-blue">Not</span> Found
            </p>
        </div>
        
        <div class="justify-center flex mt-5">
          <a href="{{route('home')}}" class="bg-btn hidden md:block  px-6 py-2 rounded ">
            Back To Home
          </a>
        </div>
    </section>

@endsection
