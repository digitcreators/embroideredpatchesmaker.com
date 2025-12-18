@extends('include.main')

@section('title', $blog->title ?? '-')
@section('description', $blog->meta_description ?? '-')
@section('canonical', $blog->canonical ?? '-')

@section('content')
<style>

    .free-features {or
        position: -webkit-sticky;
        position: sticky;
        top: 10px;
    }
    .features-point {
        padding-top: 8px;
        padding-bottom: 8px;
        line-height: 1.8;
        border-bottom: 2px solid #ecedee;
    }
    .free {
        color: #d63f3f;
        font-weight: 600;
    }
    .side-panel {
        margin-bottom: 15px;
        padding: 20px;
        border: 1px solid #E6E4E6;
        background-color: #fff;
        font-size: 14px;
        overflow: hidden;
    }
    .bg-transparent {
        background-color: transparent;
    }
    .breadcrumb-item+.breadcrumb-item {
        padding-left: .5rem;
    }
    .breadcrumb-item+.breadcrumb-item::before {
        display: inline-block;
        padding-right: .5rem;
        color: #d63f3f;
        content: "/";
    }
    .blogs-page h1 {
      font-size: 2.5rem !important; /* Example size */
      line-height: 2.5rem;
      color: #02225d;
    }
    
    .blogs-page h2 {
      font-size: 2rem !important;
    }
    
    .blogs-page h3 {
      font-size: 1.75rem;
    }
    
    .blogs-page h4 {
      font-size: 1.5rem;
    }
    
    .blogs-page h5 {
      font-size: 1.25rem;
    }
    
    .blogs-page h6 {
      font-size: 1rem;
    }
    input{
        padding: 0.3em 0.6em;
        width: 100%;
        border: 1px solid;
        border-color: rgba(0, 0, 0, 0.1);
        background: none;
        color: rgba(0, 0, 0, 0.6);
    }
     a.free-qoute:hover{
        color:#02225d;
    }
    .blog-description a{
        color: #02225d;
        font-weight: 700;
    }
</style>
<div class="">
    <section class="bg-light py-5">
        <div class="blogs-page container mx-auto lg:px-20 px-5">
            <nav class="bg-gray-100 rounded p-3 my-4" aria-label="breadcrumb">
                <ul class="bg-transparent breadcrumb ml-1 flex">
                    <li class="breadcrumb-item "><a href="{{ route('blogs') }}" class="text-dark text-decoration-none">Blogs</a></li>
                    <li class="breadcrumb-item text-dark"><a href="{{ route('blogs.category', [$category->slug])}}" class="text-dark text-decoration-none">{{ $category->name}}</a></li>
                    <li class="breadcrumb-item active text-dark text-decoration-none" aria-current="page">{{ $blog->title }}</li>
                </ul>
            </nav>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-4">
                <div class="lg:col-span-8">
                    <div class="card side-panel">
                        <a href="{{ url('storage/app/public/'.$blog->image_path) }}" target="_blank">
                            <img src="{{ url('storage/app/public/'.$blog->image_path) }}" alt="{{ $blog->title }}" class="img-fluid mx-auto card-img-top" >
                        </a>
                    </div>
                    <div class="side-panel p-4">
                        <h1 class="mb-4 text-2xl font-bold">{{ $blog->title }}</h1>
                        <div class="blog-description">{!! $blog->description !!}</div>
                    </div>
                </div>
                <div class="lg:col-span-4">
                    <div class="mb-4 side-panel">
                        <form role="search" method="get" action="{{ route('blogs.search') }}" class="">
                            <div class="flex gap-4">
                                <input class="" type="search" name="search" value="" placeholder="Search blog title..." required>
                                <button aria-label="Search" class="text-white bg-[#d52b1e] p-2 text-base hover:bg-red-500" type="submit">Search</button>
                            </div>
                        </form>
                    </div>
                    <div class="mb-4 side-panel">
                        <h3 class="text-xl font-bold text-white p-3 h5" style="background:#003448;">
                           <i class="fa fa-file-text me-2" aria-hidden="true"></i>Recent Posts</h3>
                        @if (count($blogs) > 0)
                            <ul class="list-unstyled  text-base">
                                @foreach ($blogs as $blog)
                                    <li class="py-2">
                                        <a href="{{ route('blogs.show', $blog->slug) }}" class="text-dark text-decoration-none">{{ $blog->title }}</a>
                                        </li>
                                @endforeach
                            </ul>
                        @else
                            <p>No blogs found</p>
                        @endif
                    </div>
                    <div class="mb-4 side-panel">
                        <h3 class="text-xl font-bold text-white p-3 h5" style="background:#003448;">
                            <i class="fa fa-folder-open me-2" aria-hidden="true"></i>Categories</h3>
                        <ul class="list-unstyled text-base">
                            @foreach ($categories as $category)
                                <li class="py-2"><a href="{{ route('blogs.category', $category->slug) }}" class="text-dark text-decoration-none" >{{ $category->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="text-center pt-5 mt-3">
                        <a href="{{ route('get-quote') }}" class="free-qoute text-white bg-[#d52b1e] p-2 ml-2 text-lg rounded hover:bg-red-500">
                            Get Free Instant Quote
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
