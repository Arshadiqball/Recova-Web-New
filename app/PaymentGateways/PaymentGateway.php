<?php

namespace App\PaymentGateways;

interface PaymentGateway 
{
    public function process_payment($amount,$id);
    //public function verify_payment($referenceID);
}