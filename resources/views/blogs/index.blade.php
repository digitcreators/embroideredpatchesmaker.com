@extends('include.main')

@section('title', 'Blogs by Embroidered Patches Maker – Insights & Inspiration')
@section('description', 'Discover embroidery trends, design tips, and expert insights from Embroidered Patches Maker to inspire your next creative idea.')

@section('noindex')
    {{-- This section is used to trigger the noindex meta tag in the layout --}}
@endsection

@section('content')
<style>
    .side-panel {
        padding: 20px;
        border: 1px solid #E6E4E6;
        border-radius: 5px;
        background-color: #fff;
        font-size: 14px;
        overflow: hidden;
    }
    ul.pagination{
        display: flex;
        justify-content: center;
    }
    li.page-item {
        padding:  0.5rem 1rem;
        border: 1px solid #d1d5db;
    }
    p{
        padding-left: 0.5rem;
        padding-right: 0.5rem;
    }
    .blog-title{
        padding-bottom: 0.5rem;
        border-bottom: 5px solid;
        border-color: #333;
    }
    
    .blog-date{
        color: #00000099;
        text-decoration: underline;
        margin-bottom: 0.75rem;
        font-size: 1rem;
        line-height: 1.5rem;
    }
    .more-link::after {
        content: " »";
    }
   
    input{
        padding: 0.3em 0.6em;
        width: 100%;
        border: 1px solid;
        border-color: rgba(0, 0, 0, 0.1);
        background: none;
        color: rgba(0, 0, 0, 0.6);
    }
</style>
<div class="">
    <section class="px-5 md:px-16 lg:px-20 py-10">
        <div class="container mx-auto">
            @if(isset($query))
                <div class="shadow-lg border p-3 mb-5">
                    <h2 class="text-xl font-bold">Search Results for: "{{ $query }}"</h2>
                </div>
            @endif
            <h1 class="text-3xl font-bold lg:font-medium lg:text-4xl mb-4">Blogs</h1>
        </div>
        <div class="blogs-page container mx-auto ">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="lg:col-span-8 col-lg-8 bg-white side-panel">
                    <div class="grid grid-cols-1">
                        @if (count($blogs) > 0)
                            @foreach ($blogs as $blog)
                                <h1 class="blog-title px-3 bg-white text-2xl w-full font-bold pt-2">
                                    <a href="{{ route('blogs.show',$blog->slug) }}">{{ $blog->title }}</a>
                                </h1>
                                <div class=" mb-5">
                                    <div class="bg-gray-100 blog-date flex py-3 items-center">
                                        <p class="font-light tracking-wider  text-color">
                                            {{$blog->created_at->format('F j, Y')}}
                                        </p>
                                        <span>|</span>
                                        <p class="font-semibold tracking-wide  text-color">
                                            Admin
                                        </p>
                                    </div>
                                    <a href="{{ route('blogs.show',$blog->slug) }}">
                                        <img src="{{ url('storage/app/public/'.$blog->image_path) }}" class="img-fluid mx-auto border-8 border-gray-100 hover:scale-105 hover:opacity-70 transition ease-in-out delay-150 cursor-pointer" alt="{{env('APP_NAME')}}"/>
                                    </a>
                                    {{-- <p class="text-lg text-gray-100">
                                         {{ $blog->tags->pluck('name')->join(', ') }}
                                    </p> --}}
                                    <p class="text-lg py-4 mt-0">
                                        {!! Str::limit( substr($blog->description, 3 ), 150, '...') !!} 
                                    </p>

                                    <div class="flex mt-2">
                                        <a href="{{ route('blogs.show',$blog->slug) }}" class="more-link text-white bg-[#d52b1e] p-2 text-base hover:bg-red-500">Read more</a>
                                    </div>
                                </div>
                            @endforeach                
                        @else
                            <div class="col-12">
                                <p class="text-center text-muted">No Blog found</p>
                            </div>
                        @endif
                    </div>
                    <div class="mt-5">
                        {{ @$blogs->links() }}
                    </div>
                </div>

                <div class="lg:col-span-4 col-lg-4">
               
                    <div class="mb-4 side-panel">
                        <form role="search" method="get" action="{{ route('blogs.search') }}" class="">
                            <div class="flex gap-4">
                                <input class="" type="search" name="search" value="" placeholder="Search blog title..." required>
                                <button aria-label="Search" class="text-white bg-[#d52b1e] p-2 text-base hover:bg-red-500" type="submit">Search</button>
                            </div>
                        </form>
                    </div>
                    <div class="mb-4 side-panel">
                        <h3 class="text-xl text-white p-3 h5 font-bold" style="background:#003448;">
                            <i class="fa fa-file-text me-2" aria-hidden="true"></i>Recent Posts</h3>
                        @if (count($blogs) > 0)
                            <ul class="list-unstyled py-2">
                                @foreach ($blogs as $blog)
                                    <li class="py-2">
                                        <a href="{{ route('blogs.show', $blog->slug) }}" class="text-dark text-decoration-none">{{ $blog->title }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">No blogs found</p>
                        @endif
                    </div>
                    <div class="mb-4 side-panel">
                        <h3 class="text-xl text-white p-3 h5 font-bold" style="background:#003448;">
                            <i class="fa fa-folder-open me-2" aria-hidden="true"></i>Categories</h3>
                        <ul class="list-unstyled py-2">
                            @foreach ($categories as $category)
                                <li class="py-2">
                                    <a href="{{ route('blogs.category', $category->slug) }}" class="text-dark text-decoration-none">{{ $category->name }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

