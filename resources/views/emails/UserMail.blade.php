@extends('emails.layouts.layout')
@section('content')
   <div align="center" style="background-color:white;padding-bottom:50px">
        <table align="center" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">

            <tbody style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">
                <tr>
                    <td style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">
                <tr>
                  <tr>
                    <td><div style="box-sizing:border-box;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif,'Apple Color Emoji','Segoe UI Emoji','Segoe UI Symbol'">
                        Greetings from Embroidered Patches Maker,
                        <br>
                        <br>
                        Thank you for reaching out! We have successfully received your
                        query. Please make sure the following details are correct.
                        <br>
                        <br>
                    </div>
                </td></tr>
                </tr>
                <tr>
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Name</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{$data['name']}}</strong></td>
                </tr>
                <tr>
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Email</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['email'] }}</strong></td>
                </tr>
                <tr>
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Phone</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['phone'] }}</strong></td>
                </tr>
              
                 <tr>
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Company</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['company'] }}</strong></td>
                </tr>

                              <tr>
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Non Refundable</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['non_refundable'] }}</strong></td>
                </tr>
                <tr>
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Terms & Conditions</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['t_c'] }}</strong></td>
                </tr>
                <tr>
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Cookies & Privacy Policies</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['privacy'] }}</strong></td>
                </tr>
                
                 <tr>
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Patch Type</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['badges'] }}</strong></td>
                </tr>
                 <tr>
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Unit</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['unit'] }}</strong></td>
                </tr>
                 <tr>
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Height</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['height'] }}</strong></td>
                </tr>
                 <tr>
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Width</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['width'] }}</strong></td>
                </tr>
                
                  <tr>
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Delivery</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['delivery'] }}</strong></td>
                </tr>
                  <tr>
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Coverage</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['coverage'] }}</strong></td>
                </tr>
                  <tr>
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Quantity</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['quantity'] }}</strong></td>
                </tr>
                  <tr>
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Backing</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['backing_type'] }}</strong></td>
                </tr>
                <tr>
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Border</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['border_type'] }}</strong></td>
                </tr>
                <tr>
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Thread</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['thread_type'] }}</strong></td>
                </tr>
                <tr>
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Design Name</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['design_name'] }}</strong></td>
                </tr>

                <tr>
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Detail</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['details'] }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
,
