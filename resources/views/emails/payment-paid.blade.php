@extends('emails.layouts.layout')

@section('content')
    <table style="width:100%">
        <tbody>
            <tr>
                <td>
                    <p>You have successfully paid the payment 
                        <strong style="font-weight: bold; color: #d52b1e;">{{ $invoice->amount.' '. strtoupper($invoice->currency) }}</strong> 
                    </p>
                    <p>Sign in to your account to check the order status </p>
                    <button><a style="color: white" href="{{ route('login') }}">
                            {{ __('Login') }}</a></button>

                    <p>Best Regards</p>
                    <p>Customer Support,</p>
                    <p>{{ env('APP_NAME','Embroidered Patches Maker')  }}</p>
                </td>
            </tr>

        </tbody>
    </table>
@endsection
