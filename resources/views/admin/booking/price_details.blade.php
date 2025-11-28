<?php  $price =  $datamain->price??0;
$service_price = 0;
$taxpercentage = 0;
$taxamount  = 0;
$grand_total = 0;
if(!empty($datamain->price))
{
    $service_price = $settings->inspection_charge;  
    $taxpercentage = $settings->tax_percentage;
    $taxamount = 0;
    if(!empty($settings->tax_percentage))
    {
    $taxamount = (($price * $taxpercentage)/100);
    }
    $grand_total = $service_price + $taxamount + $price;
}
?>

<h5> Price Details </h5>
                            <table class="table table-striped">
                                <tbody>
                                    <tr>
                                        <td>Subtotal: </td>
                                        <th>AED <span id="cost">{{number_format($price, 2, '.', '')}}</span> </th>
                                        <input type="hidden" value="{{number_format($price, 2, '.', '')}}" name="price">
                                    </tr>
                                    <tr>
                                        <td>Service Price: </td>
                                        <th>AED <span id="service_price">{{number_format($service_price, 2, '.', '')}}</span> </th>
                                        <input type="hidden" value="{{number_format($service_price, 2, '.', '')}}" name="service_price">
                                    </tr>
                                    <tr>
                                    
                                        <td>Tax: </td>
                                        <th>AED <spam id="tax">{{number_format($taxamount, 2, '.', '')}}</spam> </th>
                                        <input type="hidden" value="{{number_format($taxamount, 2, '.', '')}}" name="tax">
                                    </tr>
                                    <tr>
                                        <td>Grand Total: </td>
                                        <th>AED <span id="grand_total">{{number_format($grand_total, 2, '.', '')}}</span> </th>
                                        <input type="hidden" value="{{number_format($grand_total, 2, '.', '')}}" name="grand_total">
                                    </tr>
                                </tbody>
                            </table>