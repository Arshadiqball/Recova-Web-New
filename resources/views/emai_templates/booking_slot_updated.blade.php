<!DOCTYPE html>
<html>
<head>
    <title>Booking Slot Updated</title>
</head>
<body style="margin: 0; background-color: #182A7A;">
    <div marginwidth="0" marginheight="0">
        <div marginwidth="0" marginheight="0" dir="ltr" style="background-color:#182A7A;margin:0;padding:20px 0;width:100%;">
            <table border="0" cellpadding="0" cellspacing="0" height="100%" width="100%">
                <tbody>
                    <tr>
                        <td align="center" valign="top">
                            <table border="0" cellpadding="0" cellspacing="0" width="600" style="background-color:#ffffff;border-radius:10px!important;overflow:hidden;">
                                <tbody>
                                    <tr>
                                        <td>
                                            <div style="padding: 15px 20px; background:#eee;">
                                                <table style="width:100%;font-family:Roboto,Helvetica,Arial,sans-serif;">
                                                    <tbody>
                                                        <tr>
                                                            <td align="center">
                                                                <img src="{{ asset('') }}admin-assets/assets/img/logo.png" alt="Logo" style="max-width: 190px;">
                                                                <h1 style="color:#000;font-size:25px;margin:30px 0 0 0;">Booking Slot Updated</h1>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td align="center" valign="top">
                                            <table border="0" cellpadding="20" cellspacing="0" width="600" style="font-family:Roboto,Helvetica,Arial,sans-serif;">
                                                <tbody>
                                                    <tr>
                                                        <td valign="top">
                                                            <div style="color:#000;font-size:14px;line-height:150%;text-align:left;margin-top:30px">
                                                                <h4 style="font-size:16px;">Hi {{$name}},</h4>
                                                                <p style="font-size:14px;line-height:24px;color:#111941;">
                                                                    Your booking slot has been successfully updated.
                                                                </p>
                                                                <p style="font-size:14px;line-height:24px;color:#111941;">
                                                                    <strong>Date:</strong> {{$booking_date}}<br>
                                                                    <strong>Time:</strong> {{$booking_time}}
                                                                </p>
                                                                <p style="margin:20px 0 10px; font-size:14px; color:#111941;">
                                                                    You can view the updated details in your order history.
                                                                </p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <h4 style="color:#000;font-size:14px;margin:0;">Thank You,</h4>
                                                            <p style="color:#000;font-size:16px;margin:0;">The {{ config('app.name') }} Team</p>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <div style="padding:20px;background:#eee;">
                                                <p style="color:#000;text-align:center;font-size:13px;">
                                                    © {{date('Y')}} {{ config('app.name') }}. All Rights Reserved.
                                                </p>
                                            </div>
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
</body>
</html>
