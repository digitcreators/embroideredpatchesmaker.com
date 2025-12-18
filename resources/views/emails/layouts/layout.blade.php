<style>
    .table-one {
        align-items: center;
        justify-items: center;
        text-align: center;
        width: 80%;
        margin-left: auto;
        margin-right: auto;
    }

    table {
        font-family: arial, sans-serif;
        border-collapse: collapse;
        margin-left: auto;
        margin-right: auto;

    }


    img {
        width: 150px;

    }

    .div-2 {
        background-color: lightblue;
    }

    p {
        text-align: left;
        color: black;
        margin-left: 8px;
        margin-right: 8px
    }

    button {
        padding: 10px;
        padding-left: 20px;
        padding-right: 20px;
        border-radius: 10px;
        color: white;
        background: #b22234;
        margin-top: 20px;
        border: 4px solid #165266;
        font-weight: bold;
        margin-bottom: 20px;
        font-size: 20px;
        margin-left: auto;
        margin-right: auto;

    }
    button#payment {
        margin-top: 10px !important;

    }
</style>

<div style="background-color:lightgrey ">
    <div class="table-one">

        <table align="center"
            style="font-weight:normal;border-collapse:collapse;border:0;margin-left:auto;margin-right:auto;padding:0;font-family:Arial,sans-serif;color:#555559;background-color:white;font-size:16px;line-height:26px;width:600px;">
            <tbody>
                <tr>
                    <td
                        style="border-collapse:collapse;padding:0;border:0;color:#555559;font-family:Arial,sans-serif;font-size:16px;line-height:26px">
                        <table
                            style="width:100%; font-weight:normal;border-collapse:collapse;border:0;padding:0;font-family:Arial,sans-serif">
                            <tbody>
                                <tr>
                                    <td colspan="4" valign="top"
                                        style="border-collapse:collapse;border:0;margin:0;padding:0;color:#555559;font-family:Arial,sans-serif;font-size:16px;line-height:26px;background-color:#0033488f;border-bottom:4px solid #b22234;text-align:center">
                                        <a href="{{ route('home') }}" target="_blank">
                                            <img src="{{ asset('images/email-logo3.webp') }}" width="150" height="55"
                                                alt="{{ env('APP_NAME', 'Embroidered Patches Maker') }}"
                                                style="width:150px; margin-top:10px;">
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="border-collapse:collapse;border:0;background-color:#fff ;padding:20px; ">
                                        @yield('content')
                                    </td>
                                </tr>
                                <tr>
                                    <td
                                        style="border-collapse:collapse;border:0;padding: 10px;background-color: #0033488f">
                                        <table cellspacing="0" cellpadding="0" border="0" align="center">
                                            <tr>
                                                <td align="center" style="padding:0 5px;">
                                                    <a href="https://www.facebook.com/embroideredpatchesmaker/">
                                                        <img src="{{ asset('imgs/email-footer/5a22b43e909176.0984090415122238065922.png') }}"
                                                            alt="Facebook" width="20" height="20"
                                                            style="display:block; width:20px; height:20px; border:0; outline:none; text-decoration:none;">
                                                    </a>
                                                </td>
                                                <td align="center" style="padding:0 5px;">
                                                    <a href="https://www.instagram.com/embroideredpatchesmaker/">
                                                        <img src="{{ asset('imgs/email-footer/5a355496a61e55.7452819615134445026804.png') }}"
                                                            alt="Instagram" width="20" height="20"
                                                            style="display:block; width:20px; height:20px; border:0; outline:none; text-decoration:none;">
                                                    </a>
                                                </td>
                                                <td align="center" style="padding:0 5px;">
                                                    <a href="https://api.whatsapp.com/send?phone=971522505702">
                                                        <img src="{{ asset('imgs/email-footer/whatsapp-icon.png') }}" alt="WhatsApp" width="20"
                                                            height="20"
                                                            style="display:block; width:20px; height:20px; border:0; outline:none; text-decoration:none;">
                                                    </a>
                                                </td>
                                                <td align="center" style="padding:0 5px;">
                                                    <a href="https://www.pinterest.com/embroideredpatchesmaker/">
                                                        <img src="{{ asset('imgs/email-footer/pinterest.png') }}" alt="Pinterest" width="20"
                                                            height="20"
                                                            style="display:block; width:20px; height:20px; border:0; outline:none; text-decoration:none;">
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>

                                        <p style="text-align: center;">© {{ now()->year }}. All rights reserved <a
                                                href="{{ route('home') }}" style="color: black;">embroideredpatchesmaker.com</a>
                                        </p>

                                    </td>

                                </tr>
                            </tbody>
                        </table>

                    </td>
                </tr>
            </tbody>
        </table>

    </div>

</div>
