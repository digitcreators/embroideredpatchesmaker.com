@extends('emails.layouts.layout')

@section('content')
    
        <p>Dear</p>
        <p style="font-weight:bold ;font-size:20px">{{ $user->name }}</p>
        <p>Greetings! I hope this email finds you well.</p>

        <p>I am writing to provide you with a quote for your custom patches. 
            The cost for <span style="font-weight:bold; color: #d52b1e;">{{ $order->quantity }}</span> patches will be around 
            <span style="font-weight:bold; color: #d52b1e;">{{ addCurrency($invoice->amount ) }}</span>.
        </p>
        
        <p style="margin-top:10px !important;"><span style="font-weight:bold; color: #d52b1e;">To confirm your order, </span>Kindly make payment using below link:</p>
        <table cellspacing="0" cellpadding="0" border="0" align="center" style="margin:20px auto;">
            <tr>
                <td style="border-radius:8px; background-color: #b22234">
                  <table cellspacing="0" cellpadding="0" border="0">
                    <tr>
                      <td align="center" 
                          style="font-size:16px; font-family:Arial, sans-serif; color:#ffffff; font-weight:bold; border: 4px solid #165266;
                                 padding:12px 24px; display:block;">
                        <a style="color: white" href="{{ route('invoice', ['reference' => $invoice->ref_no]) }}">
                            Pay {{ addCurrency($invoice->amount) }}
                        </a>
                      </td>
                    </tr>
                  </table>
                </td>
            </tr>
        </table>
        
        @if($order->delivery == 'Standard')
            <p style="font-weight: bold; color: black;">Order will be deliver within 20 to 25 days which includes a complimentary mock-up of your design.</p>
        @else
            <p style="font-weight: bold; color: black;">Order will be deliver within 10 to 14 days which includes a complimentary mock-up of your design.</p>
        @endif

        <p>Following are the details recieved for the order uploaded by you</p>

        <p style="font-size:25px ;font-bold ;margin-bottom:20px;text-align:center; color:black">Order Details</p>
        <table>
            <tr>
                <th style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    Name</th>
                <td style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    <strong>{{ $user->name }}</strong></td>
            </tr>
            <tr>
                <th style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    Email</th>
                <td style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    <strong>{{ $user->email }}</strong></td>
            </tr>
            <tr>
                <th style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    Phone</th>
                <td style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    <strong>{{ $order->phone }}</strong></td>
            </tr>
            <tr>
                <th style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    Patch Type</th>
                <td style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    <strong>{{ $order->patch_type ?? '-' }}</strong></td>

            </tr>
            <tr>
                <th style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    Border Type </th>
                <td style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    <strong> {{ $order->border_type ?? '-' }}</strong></td>

            </tr>
            <tr>
                <th style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    Thread Type</th>
                <td style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    <strong>{{ $order->thread_type ?? '-' }}</strong></td>
            </tr>
            <tr>
                <th style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    Backing Type</th>
                <td style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    <strong>{{ $order->backing ?? '-' }}</strong></td>
            </tr>
            <tr>
                <th style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    Unit </th>
                <td style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    <strong> {{ $order->unit ?? '-' }}</strong></td>
            </tr>
            <tr>
                <th style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    Width</th>
                <td style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    <strong>{{ $order->width }}</strong></td>
            </tr>
            <tr>
                <th style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    Height</th>
                <td style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    <strong>{{ $order->height ?? '-' }}</strong></td>
            </tr>
            <tr>
                <th style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    Coverage </th>
                <td style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    <strong> {{ $order->coverage ?? '-' }}</strong></td>
            </tr>
            <tr>
                <th style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    Quantity</th>
                <td style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    <strong>{{ $order->quantity ?? '-' }}</strong></td>
            </tr>
            <tr>
                <th style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    Details</th>
                <td style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    <strong>{{ $order->details?? '-' }}</strong></td>
            </tr>
            <tr>
                <th style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    Delivery</th>
                <td style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    <strong>{{ $order->delivery ?? '-' }}</strong></td>
            </tr>
            <tr>
                <th style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    Date</th>
                <td style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    <strong>{{ showDate($order->created_at ?? '-' ) }}</strong></td>
            </tr>
            <tr>
                <th style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    Total Cost</th>
                <td style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                    <strong>{{ addCurrency($invoice->amount ) }}</strong></td>
            </tr>
        </table>
        
        <p>Best Regards</p>
        <p>Customer Support,</p>
        <div style="text-align: left;margin-left:8px; margin-right: 8px;color:black">{{ env('APP_NAME','Embroidered Patches Maker') }}</div>
    
@endsection
