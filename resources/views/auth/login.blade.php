@extends('include.main')
@section('title', 'Login')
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
            <form action="{{ route('login') }}" method="POST"
                class="border-4 border-color-secondry shadow-md rounded-lg px-4 mb-3 pb-6 flex flex-col md:ml-auto w-full space-y-2  login-form">
                @csrf
                <div class="bg-[#F6EDEE] py-2 px-5 rounded-t-lg">
                    <p class="text-3xl text-center text-white font-semibold">
                        {{ trans('Login') }}
                    </p>
                </div>
                @if (session('success'))
                    <div class="alert mt-3 bg-green-200 border-t-4 border-green-600 rounded text-teal-900 text-sm shadow-md"
                        role="alert">
                        <div class="py-2" style="color: green; font-size: 15px;">
                            <p class="text-center font-bold">{{ session('success') }}</p>
                        </div>
                    </div>
                @elseif (session('error'))
                    <div class="alert mt-3 bg-white border-t-4 border-red-500 rounded  shadow-md" role="alert">
                        <div class="py-2">
                            <p class="text-center text-red-500  font-bold">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif
                <div class="mb-2 pt-3">
                    <input id="email" type="email" class="input-control @error('email') error-field @enderror"
                        required autocomplete="email" autofocus placeholder="{{ trans('Email') }}"
                        name="email" value="{{ old('email', null) }}">
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong class="text-red-400">{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="">
                    <input id="password" type="password" class="input-control @error('password') error-field @enderror"
                        required autocomplete="password" autofocus placeholder="{{ trans('Password') }}"
                        name="password" value="{{ old('password', null) }}">
                    @error('password')
                        <div class="invalid-feedback">Please enter your password!</div>
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-8">
                        <div class="icheck-primary">
                            <input type="checkbox" name="remember" id="remember">
                            <label for="remember" class="text-black">{{ trans('Remember Me') }}</label>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn bg-[#F6EDEE] btn-block btn-flat text-white">
                    {{ trans('Login') }}
                </button>

                <p class="text-center">
                    <span class="px-2 text-black">or continue with</span>
                </p>

                <div class="flex w-full space-x-1 mx-auto justify-center">
                    <a href="{{ route('register') }}" class="bg-[#D52B1E] flex py-3 px-5 btn-inline rounded text-white space-x-2">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="20" height="20" fill="#fff"><path d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512H418.3c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304H178.3z"/></svg>
                        <span>
                            Register
                        </span>
                    </a>
                </div>
            @if (Route::has('password.request'))
            <div class=" text-center">
                <a class="text-black font-bold hover:text-red-500" href="{{ route('password.request') }}">
                    {{ trans('Forgot your Password?') }}
                </a>
            </div>
            @endif
            </form>
        </div>
        <div></div>
    </div>
</section>
@endsection