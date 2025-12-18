@extends('include.main')

@section('content')
<section class="mx-5">
    <div class="grid grid-cols-3 mx-auto lg:px-4 py-6">
        <div></div>
        <div class="panel">
            <form action="{{ route('password.update') }}" method="POST"
                class="border-4 border-color-secondry shadow-md rounded-lg px-4 pt-2 pb-6 flex flex-col md:ml-auto w-full space-y-2 ">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="bg-[#D52B1E] py-2 px-5 rounded-t-lg">
                    <p class="text-3xl text-center text-white font-semibold">
                        {{ trans('Reset Password') }}
                    </p>
                </div>

                <div class="mb-2">

                    <input id="email" type="email" placeholder="Email"
                        class="form-control input-control @error('email') is-invalid @enderror" name="email"
                        value="{{ $email ?? old('email') }}" required autocomplete="email" readonly autofocus>
                    @error('email')
                        <span class="text-red-500" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror


                </div>


                <div class="mb-2">

                    <input id="password" type="password" placeholder="Login Password"
                        class=" input-control @error('password') is-invalid @enderror" name="password" required
                        autocomplete="new-password">
                    @error('password')
                        <span class="text-red-500" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div>
                    <input id="password-confirm" type="password" placeholder="Confirm Password"
                        class="input-control" name="password_confirmation" required autocomplete="new-password">
                </div>



                <button type="submit" class="btn bg-[#D52B1E] btn-block text-white btn-flat hover:bg-red-500">
                    {{ __('Reset Password') }}
                </button>


            </form>
        </div>
        <div></div>
    </div>
</section>
@endsection

