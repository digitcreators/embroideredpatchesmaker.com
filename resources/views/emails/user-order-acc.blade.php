@extends('emails.layouts.layout')

@section('content')
    
        @if($flag == true)
            <p>Hello!</p>
            <p style="font-weight:bold ;font-size:20px">{{ $user->name }}</p>
            <p>Greetings From {{ env('APP_NAME', 'Embroidered Patches Maker') }}</p>
            <p>Your Account has been created successfully the following are your login credentials.</p>

            <p style="font-size:25px ;font-bold ;margin-bottom:20px;text-align:center;color:black">Account Details</p>
            <table>
                <tr>
                    <th
                        style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                        email</th>
                    <td
                        style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                        <strong>{{ $user->email }}</strong></td>
                </tr>
                <tr>
                    <th
                        style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                        password</th>
                    <td
                        style="border: 2px solid black;text-align: left;padding: 8px;width: 14rem;color: black;font-size: 17px;">
                        <strong>{{ $password }}</strong></td>
                </tr>
            </table>
            <table cellspacing="0" cellpadding="0" border="0" align="center" style="margin:20px auto;">
                <tr>
                    <td bgcolor="#b22234" style="border-radius:8px; ">
                      <table cellspacing="0" cellpadding="0" border="0">
                        <tr>
                          <td align="center" 
                              style="font-size:16px; font-family:Arial, sans-serif; color:#ffffff; font-weight:bold; border: 4px solid #165266;
                                     padding:12px 24px; display:block;">
                            <a href="{{ route('login') }}" 
                               style="color:#ffffff; text-decoration:none; display:block;">
                              Login
                            </a>
                          </td>
                        </tr>
                      </table>
                    </td>
                </tr>
            </table>

        @endif

        <p>We have recieved your Order. Our expert team is checking your requirements and you will receive price quotation soon as per the details.</p>


        <p>For any further queries, feel free to contact us via email or Online Chat,</p>
        <table cellspacing="0" cellpadding="0" border="0" align="center" style="margin:20px auto;">
            <tr>
                <td style="border-radius:8px; background-color: #b22234">
                  <table cellspacing="0" cellpadding="0" border="0">
                    <tr>
                      <td align="center" 
                          style="font-size:16px; font-family:Arial, sans-serif; color:#ffffff; font-weight:bold;
                                 padding:12px 24px; display:block;">
                        <a href="{{ config('app.tawk_to') }}" 
                           style="color:#ffffff; text-decoration:none; display:block;">
                          Live Chat
                        </a>
                      </td>
                    </tr>
                  </table>
                </td>
            </tr>
        </table>
        
        <p>if you want to share more information related to your order , you can simply email us at <a href="mailto:info@embroideredpatchesmaker.com">info@embroideredpatchesmaker.com</a></p>
        <p>Best Regards</p>
        <p>Customer Support,</p>
        <div style="text-align: left;margin-left:8px; margin-right: 8px;color:black">{{ env('APP_NAME','Embroidered Patches Maker') }}</div>
    
@endsection
