<!DOCTYPE html>
<html>
    <head>
        <title> </title>
    </head>
    <body style="margin: 0; background-color: #182a7a;">
        <div marginwidth="0" marginheight="0">
            <div marginwidth="0" marginheight="0" id="" dir="ltr" style="background-color: #182a7a; margin: 0; padding: 20px; width: 100%; margin: 0;">
                <table border="0" cellpadding="0" cellspacing="0" height="100%" width="100%">
                    <tbody>
                        <tr>
                            <td align="center" valign="top">
                                <table border="0" cellpadding="0" cellspacing="0" width="600" style="background-color: #ffffff; border: 0px solid #289e61; border-radius: 10px !important; overflow: hidden;">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div style="padding: 15px 20px; background: #eee; padding-bottom: 15px;">
                                                    <table style="background: #eee; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif; font-size: 14px; width: 100%;">
                                                        <tbody>
                                                            <tr>
                                                                <td>
                                                                    <img src="{{ asset('') }}admin-assets/assets/img/logo.png" alt="" style="max-width: 190px; margin-bottom: 0px; ">
                                                                    <h1 style="color: #000000; font-size: 30px; line-height: 100%;">Order Confirmed - Your AutoSplash Service & Products Are on the Way!</h1>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td align="center" valign="top">
                                                <table border="0" cellpadding="0" cellspacing="0" width="600">
                                                    <tbody>
                                                        <tr>
                                                            <td valign="top" style="background-color: #ffffff; padding: px px 0;">
                                                                <table border="0" cellpadding="20" cellspacing="0" width="100%" style="font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td valign="top" style="padding-bottom: 0px;">
                                                                                <div
                                                                                    style="
                                                                                        color: #636363;
                                                                                        font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif;
                                                                                        font-size: 14px;
                                                                                        line-height: 150%;
                                                                                        text-align: left;
                                                                                        margin-top: 30px;
                                                                                    "
                                                                                >
                                                                                    <h4 style="font-weight: 600; font-size: 18px;">Hi {{$name}},</h4>
                                                                                    <p style="margin: 0 0 0; font-size: 14px; line-height: 26px; color: #000000; text-align: left;">
                                                                                        Thank you for your order <b> #{{config('global.order_prefix').date(date('Ymd', strtotime($order->created_at))).$order->order_id}}</b> with AutoSplash!
                                                                                        We've received your request and are getting everything ready.
                                                                                    </p>
                                                                                </div>
                                                                            </td>
                                                                        </tr>

                                                                        <tr>
                                                                            <td>
                                                                                <table>
                                                                                    <tbody>
                                                                                        <tr>
                                                                                            <td style="width: 50%; padding: 15px 0px 0; font-size: 14px;">
                                                                                                <h4 style="margin: 0 0 20px; ">Service Details</h4>

                                                                                                <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse: collapse; font-size: 14px; color: #000;">
                                                                                                    <thead>
                                                                                                        <tr>
                                                                                                            <th style="background-color: #f2f2f2; padding: 8px; border: 1px solid #ddd;">#</th>
                                                                                                            <th style="background-color: #f2f2f2; padding: 8px; border: 1px solid #ddd;">Order Type</th>
                                                                                                            <th style="background-color: #f2f2f2; padding: 8px; border: 1px solid #ddd;">Image</th>
                                                                                                            <th style="background-color: #f2f2f2; padding: 8px; border: 1px solid #ddd;">Name</th>
                                                                                                            <th style="background-color: #f2f2f2; padding: 8px; border: 1px solid #ddd;">Quantity</th>
                                                                                                            <th style="background-color: #f2f2f2; padding: 8px; border: 1px solid #ddd;">Total</th>
                                                                                                            <th style="background-color: #f2f2f2; padding: 8px; border: 1px solid #ddd;">Payment Method</th>
                                                                                                            <th style="background-color: #f2f2f2; padding: 8px; border: 1px solid #ddd;">Car Details</th>
                                                                                                        </tr>
                                                                                                    </thead>
                                                                                                    <tbody>
                                                                                                        <?php $i=0; ?>
                                                                                                        @foreach($order->order??[] as $service)
                                                                                                        <?php $i++;
                                                                        
                                                                        $order_types=[1=>'Service',2=>'Product'];?>

                                                                                                        <tr>
                                                                                                            <td style="padding: 8px; border: 1px solid #ddd;">{{$i}}</td>
                                                                                                            <td style="padding: 8px; border: 1px solid #ddd;">{{$order_types[$service->item_type]}}</td>
                                                                                                            <td style="padding: 8px; border: 1px solid #ddd;">
                                                                                                                @if($service->item_type==1)
                                                                                                                <span>
                                                                                                                    @if (isset($service->service->image) && $service->service->image != '')
                                                                                                                    <img
                                                                                                                        id="image-preview"
                                                                                                                        style="width: 100px; height: 90px;"
                                                                                                                        class="img-responsive mb-2"
                                                                                                                        data-image="{{ asset($service->service->image) }}"
                                                                                                                        src="{{ asset($service->service->image) }}"
                                                                                                                    />
                                                                                                                    @endif
                                                                                                                </span>
                                                                                                                @else
                                                                                                                <span>
                                                                                                                    @if ($service->product->images->first() && $service->product->images->first() != '')
                                                                                                                    <img
                                                                                                                        id="image-preview"
                                                                                                                        style="width: 100px; height: 90px;"
                                                                                                                        class="img-responsive mb-2"
                                                                                                                        data-image="{{$service->product->images->first()->image_name }}"
                                                                                                                        src="{{ $service->product->images->first()->image_name }}"
                                                                                                                    />
                                                                                                                    @endif
                                                                                                                </span>
                                                                                                                @endif
                                                                                                            </td>
                                                                                                            <td style="padding: 8px; border: 1px solid #ddd;">
                                                                                                                @if($service->item_type==1) {{$service->service->name??'N/A'}} @else {{$service->product->product_name??'N/A'}} @endif
                                                                                                            </td>
                                                                                                            <td style="padding: 8px; border: 1px solid #ddd;">
                                                                                                                {{$service->quantity}}
                                                                                                            </td>
                                                                                                            <td style="padding: 8px; border: 1px solid #ddd;">
                                                                                                                {{$service->price}}
                                                                                                            </td>
                                                                                                            <td style="padding: 8px; border: 1px solid #ddd;">
                                                                                                                @if($order->payment_mode=='3')
                                                                                                                    Cash
                                                                                                                     @elseif($order->payment_type=='3')
                                                                                                                    Apple
                                                                                                                    @else
                                                                                                                    {{$service->is_membership_credit?'Subscription':'Card'}}
                                                                                                                    @endif
                                                                                                            </td>

                                                                                                            <td style="padding: 8px; border: 1px solid #ddd;">
                                                                                                                @if(!empty($service->car)) {{$service->car->manufacturer->name??''}}<br />
                                                                                                                {{$service->car->model->model??''}}<br />
                                                                                                                {{$service->car->color->name??''}}<br />
                                                                                                                {{$service->car->state_data->name??''}}<br />
                                                                                                                {{$service->car->year??''}} {{$service->car->plate_number??''}}<br />
                                                                                                                @endif
                                                                                                            </td>
                                                                                                        </tr>

                                                                                                        @endforeach
                                                                                                    </tbody>
                                                                                                </table>
                                                                                            </td>
                                                                                        </tr>
                                                                                    </tbody>
                                                                                </table>
                                                                            </td>
                                                                        </tr>

                                                                        <tr>
                                                                            <td style="padding: 0 20px">
                                                                                <h4 style=" margin: 0 0 20px; ">Payment Summary</h4>
                                                                                <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse: collapse; font-size: 14px; color: #000;">
                                                                                    <tbody>
                                                                                        <tr>
                                                                                            <th style="padding: 8px; border: 1px solid #ddd;">Sale Amount :</th>

                                                                                            <td style="padding: 8px; border: 1px solid #ddd;">
                                                                                                <div style="float: left;">
                                                                                                    <p><img src="{{ asset('') }}front_end/image/UAE_Dirham_Symbol.png" width="20" class="img-fluid" alt="AED" /> {{ number_format($order->total, 2, '.', '') }}</p>
                                                                                                </div>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <th style="padding: 8px; border: 1px solid #ddd;">VAT :</th>
                                                                                            <td style="padding: 8px; border: 1px solid #ddd;">
                                                                                                <div style="float: left;">
                                                                                                    <p><img src="{{ asset('') }}front_end/image/UAE_Dirham_Symbol.png" width="20" class="img-fluid" alt="AED" /> {{ number_format($order->vat, 2, '.', '') }}</p>
                                                                                                </div>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <th style="padding: 8px; border: 1px solid #ddd;">Sub Total :</th>
                                                                                            <td style="padding: 8px; border: 1px solid #ddd;">
                                                                                                <div style="float: left;">
                                                                                                    <p><img src="{{ asset('') }}front_end/image/UAE_Dirham_Symbol.png" width="20" class="img-fluid" alt="AED" /> {{ number_format($order->total + $order->vat, 2, '.', '') }}</p>
                                                                                                </div>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <th style="padding: 8px; border: 1px solid #ddd;">Discount :</th>
                                                                                            <td style="padding: 8px; border: 1px solid #ddd;">
                                                                                                <div style="float: left;">
                                                                                                    <p><img src="{{ asset('') }}front_end/image/UAE_Dirham_Symbol.png" width="20" class="img-fluid" alt="AED" /> {{ number_format($order->discount, 2, '.', '') }}</p>
                                                                                                </div>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <th style="padding: 8px; border: 1px solid #ddd;">Grand Total:</th>
                                                                                            <td style="padding: 8px; border: 1px solid #ddd;">
                                                                                                <div style="float: left;">
                                                                                                    <p><img src="{{ asset('') }}front_end/image/UAE_Dirham_Symbol.png" width="20" class="img-fluid" alt="AED" /> {{ number_format($order->grand_total, 2, '.', '') }}</p>
                                                                                                </div>
                                                                                            </td>
                                                                                        </tr>
                                                                                    </tbody>
                                                                                </table>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="padding: 0 20px">
                                                                                <p>
                                                                                    You will receive updates as your order progresses. You can also track everything in real time inside the
                                                                                    <span style="color: #000000; font-size: 14px; margin: 0px 0px 8px; text-align: left; font-weight: 700;">AutoSplash</span> app.
                                                                                </p>
                                                                                <p>Thanks for choosing AutoSplash – we’re excited to serve you and your ride!</p>
                                                                                <h4 style="color: #000000; font-size: 14px; margin: 0px 0px 8px; text-align: left; font-weight: 700;">Stay shiny,</h4>
                                                                                <p style="color: #000000; font-size: 16px; margin: 0px 0px 10px; text-align: left; font-weight: 700;">The AutoSplash Team</p>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div style="padding: 20px; background: #eee;">
                                                    <table style="background: #eee; font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif; font-size: 14px; width: 100%;">
                                                        <tbody>
                                                            <tr>
                                                                <td style="text-align: center;">
                                                                    <p style="color: #000;">&#169;{{date('Y')}} {{ config('app.name') }}. All Rights Reserved.</p>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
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
