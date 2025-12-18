@extends('include.main')

@section('title', 'Password Reset')
@section('description', '')
@section('canonical', config('app.url') .'/'. Request::path() )
@section('noindex')
    {{-- This section is used to trigger the noindex meta tag in the layout --}}
@endsection

@section('content')
<section class="mx-5">
    <div class="grid grid-cols-1 lg:grid-cols-3 mx-auto px-4 py-10">
        <div></div>
        <div class="panel">
            <div class="my-auto lg:mt-32">
                @if (session('status'))
                    <div class="alert bg-green-500 text-white py-2 text-center my-4 font-bold rounded-lg" role="alert">
                        {{ session('status') }}
                    </div>
                @endif
            <form action="{{ route('password.email') }}" method="POST" class="border-4 border-color-secondry shadow-md rounded-lg px-4 pt-2 pb-6 flex flex-col md:ml-auto w-full space-y-2 my-auto login-form">
                @csrf
                <div class="mb-2">
                    <input id="email" type="email"
                        class="input-control @error('email') error-field @enderror" required
                        autocomplete="email" autofocus placeholder="{{ trans('Email') }}" name="email"
                        value="{{ old('email', null) }}">
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong class="text-red-400">{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                
                <button type="submit" class="btn bg-[#D52B1E] text-white btn-block btn-flat">
                    {{ trans('Send Password Reset Link') }}
                </button>

                
            </form>
            </div>
            
        </div>
        <div></div>
    </div>
</section>
@endsection


