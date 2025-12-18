@extends('emails.layouts.layout')
@section('content')

    <div>
        <table align="center" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">

            <tbody style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">
                <tr>
                    <td style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">
                <tr>
                    <div align='center' style="line-height: 12.8px; font-size: 36px;">
                        <!--{{ env('APP_NAME', config('app.name')) }} Contact Query Details,-->
                        <br>
                        <br>
                        <strong>Order Information:</strong>
                        <hr>
                    </div>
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
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Details</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['details'] }}</strong></td>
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
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Service</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['service'] }}</strong></td>
                </tr>
                  <tr>
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Type</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['type'] }}</strong></td>
                </tr>
                  <tr>
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Quantity</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['quantity'] }}</strong></td>
                </tr>
                  <tr>
                    <th class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px">Deadline</th>
                    <td class="table_style" style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative;border:2px solid #00526C;text-align:left;padding:8px;width:14rem;color:black;font-size:17px"><strong style="box-sizing:border-box;font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';position:relative">{{ $data['deadline'] }}</strong></td>
                </tr>
               
               
            </tbody>
        </table>
    </div>
@endsection
,
