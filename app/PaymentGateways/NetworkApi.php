<?php

namespace App\PaymentGateways;

use App\PaymentGateways;
use Exception;
use App\Models\CustomerBooking;

class NetworkApi implements PaymentGateway
{
    
    public function __construct($request)
    {
        // $sandbox="sandbox.";
        // $this->outletRef="456dc6eb-b3f4-4507-8d1a-894ebd4dae21";
        // $this->apikey="NzgwZWQ0N2MtYzRiYy00NzI5LTg1MDEtMTI5NzRkMzcxMmE0OmI2NzA0MGI0LTIyY2ItNDA5Ny1iZTYwLWMwMDRjZjFhODgyZg==";
        // if($live){
            $sandbox            = config('app.sandbox');//for live url it would be empty string and for text it would be 'sandbox.'
            $this->outletRef    = config('app.outletRef');
            $this->apikey       = config('app.apikey');
        // }
        
        $this->access_token_url = "https://api-gateway.".$sandbox."ngenius-payments.com/identity/auth/access-token";
        $this->orders_url  = "https://api-gateway.".$sandbox."ngenius-payments.com/transactions/outlets/".$this->outletRef."/orders";
    }
  
    public function makePaymentWeb($data, $user_id = 0, $amount = 0, $transaction_id = 0, $shippingAddress = [])
    {
        $type = new \StdClass();
        $type->grant_type                 = "client_credentials"; 
        
        $ch = curl_init(); 
        curl_setopt($ch, CURLOPT_URL, $this->access_token_url); 
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "accept: application/vnd.ni-identity.v1+json",
            "authorization: Basic ".$this->apikey,
            "content-type: application/vnd.ni-identity.v1+json"
          )); 
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);   
        curl_setopt($ch, CURLOPT_POST, 1); 
        curl_setopt($ch, CURLOPT_POSTFIELDS,  json_encode($type)); 
        $output = json_decode(curl_exec($ch));
        // dd($output);
        if(!isset($output->access_token)){
            return $output;
        }
        $access_token = $output->access_token;

        // dd($amount * 100);
        $order = new \StdClass();
        $order->action                 = "SALE"; 
        $order->amount                  = new \StdClass();
        $order->amount->currencyCode   = "AED"; // Payment currency ('AED' only for now)
        $order->amount->value          = $amount; // Minor units (1000 = 10.00 AED)
        $order->language               = "en"; // Payment page language ('en' or 'ar' only)
        $order->merchantOrderReference = time(); // Payment page language ('en' or 'ar' only)
        $order->emailAddress           = $data['email'];
        $order->billingAddress         = new \StdClass();
        $order->merchantAttributes         = new \StdClass();
        $order->merchantDefinedData         = new \StdClass();

        $order->billingAddress->firstName = $data['first_name'];
        $order->billingAddress->lastName  = $data['last_name'];

        $order->merchantAttributes->redirectUrl = url('payment_response');
        $order->merchantAttributes->cancelUrl   = url('payment_cancel');
        $order->billingAddress->address1        = $data['address'] ?? '';// "Al Karama - Dubai - United Arab Emirates";

        $order->merchantAttributes->cancelText           = "Cancel transaction";
        $order->merchantAttributes->skipConfirmationPage = true;
        $order->merchantDefinedData->transaction_id   = $data['client_reference_id'];//$transaction_id;
        $order->merchantDefinedData->user_id    = $data['user_id'];
        $order->merchantDefinedData->amount     = $data['amount'];
        $order->merchantDefinedData->booking_id = $data['client_reference_id'];//$data['id'];

        $json = json_encode($order);
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $this->orders_url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        "Authorization: Bearer ".$access_token, 
        "Content-Type: application/vnd.ni-payment.v2+json",
        "Accept: application/vnd.ni-payment.v2+json"));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json);

        $output = json_decode(curl_exec($ch));
        curl_close ($ch);
        
        return $output;

    }
    public function process_payment($data,$requestdata)
    { 
       $output = $this->makePaymentWeb($data, 0, $data['amount']);
        $response = array(
            'success' => false,
        );
       try {
           $order_reference = $output->reference;
           $order_paypage_url = $output->_links->payment->href;
           $response = array(
                'success' => true,
                'paymentUrl' => $order_paypage_url,
                'output' => $output,
            );
       } catch (\Exception $e) {
           
       }
        return $response;
    }
   
    public function verify_payment($id)
    {
        $type = new \StdClass();
        $type->grant_type                 = "client_credentials"; 
        
        $ch = curl_init(); 
        curl_setopt($ch, CURLOPT_URL, $this->access_token_url); 
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "accept: application/vnd.ni-identity.v1+json",
            "authorization: Basic ".$this->apikey,
            "content-type: application/vnd.ni-identity.v1+json"
          )); 
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);   
        curl_setopt($ch, CURLOPT_POST, 1); 
        curl_setopt($ch, CURLOPT_POSTFIELDS,  json_encode($type)); 
        $output = json_decode(curl_exec($ch)); 
        $token = $output->access_token;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->orders_url.'/'.$id);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        "Authorization: Bearer ".$token, 
        "Content-Type: application/vnd.ni-payment.v2+json",
        "Accept: application/vnd.ni-payment.v2+json"));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $output = json_decode(curl_exec($ch),true);
        curl_close ($ch);
        // dd($output);
        $response = array(
            'success' => false,
        );
        
        if(isset($output['_embedded']['payment'][0]['state'])){
            $response = array(
                'success' => true,
                'status' => $output['_embedded']['payment'][0]['state'],
                'res' => $output,
            );
        }else{
            $response['message'] = $output['message'] ?? 'Unable to verify the payment.';
        }
        $response['output'] = $output ?? [];

        return $response;
    }
}