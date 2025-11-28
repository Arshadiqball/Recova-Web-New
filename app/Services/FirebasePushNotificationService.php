<?php

namespace App\Services;

use GuzzleHttp\Client;

class FirebasePushNotificationService
{
    protected $firebaseAuthService;
    protected $httpClient;

    public function __construct(FirebaseAuthService $firebaseAuthService)
    {
        $this->firebaseAuthService = $firebaseAuthService;
        $this->httpClient = new Client();
    }

    public function sendNotification($targetToken, $title, $body)
   {
   
        $accessToken = $this->firebaseAuthService->getAccessToken();

        // Prepare cURL options
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://fcm.googleapis.com/v1/projects/' . env('FIREBASE_PROJECT_ID') . '/messages:send',
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false, // Adjust based on your security requirements (consider using CURLOPT_CAINFO)
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS => json_encode([
                'message' => [
                    'token' => $targetToken,
                    'notification' => $title,
                    'data' => $body,
                ],
            ]),
        ]);

        // Execute the cURL request and handle errors
        $response = curl_exec($curl);
        $curlError = curl_error($curl);
        curl_close($curl);

        if ($curlError) {
            // Log or handle curl error (e.g., throw an exception)
            error_log("cURL Error: $curlError");
            return null;
        }

        //return $response;

       
   
      }

    public function sendNotification_old($targetToken, $title, $body)
    {
        try {
            
            if(strlen($targetToken) > 100)
            {
                $accessToken = $this->firebaseAuthService->getAccessToken();
            
            
                $response = $this->httpClient->post('https://fcm.googleapis.com/v1/projects/'.env('FIREBASE_PROJECT_ID').'/messages:send', [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $accessToken,
                        'Content-Type' => 'application/json',
                    ],
                    'json' => [
                        'message' => [
                            'token' => $targetToken,
                            'notification' => $title,
                            'data'=>$body,
                        ],
                    ],
                ]);
                 
                //printr($response->getBody()->getContents());
                return $response->getBody()->getContents();
            }
            else
            {
                return 0;
            }
           
        } catch (RequestException $e) {
            // Handle exceptions, e.g., log errors or throw a custom exception
            return null; // Or handle differently based on your application's needs
        }
    }

    public function sendNotificationsss($targetToken, $title, $body)
    {
        try {
           
            $accessToken = $this->firebaseAuthService->getAccessToken();
            
            // Prepare the Firebase Cloud Messaging API request
            $response = $this->httpClient->post('https://fcm.googleapis.com/v1/projects/'.env('FIREBASE_PROJECT_ID').'/messages:send', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'message' => [
                        'token' => $targetToken,
                        'notification' => [
                            'title' => "test",
                            'body' => "desc",
                        ],
                    ],
                ],
            ]);
            //printr($response); exit;
            
            $resp= $response->getBody()->getContents();
            printr(json_decode($resp));
        } catch (RequestException $e) {
            //printr($e->getMessage());
            // Handle exceptions, e.g., log errors or throw a custom exception
            return null; // Or handle differently based on your application's needs
        }
    }

    public function sendNotificationOld($targetToken, $title, $body)
    {
        $accessToken = $this->authService->getAccessToken();

        $client = new Client();
        $response = $client->post('https://fcm.googleapis.com/v1/projects/'.env('FIREBASE_PROJECT_ID').'/messages:send', [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'message' => [
                    'token' => $targetToken,
                    'notification' => [
                        'title' => $title,
                        'body' => $body,
                    ],
                ],
            ],
        ]);

        return $response->getBody()->getContents();
    }
    function send($fields,  $url ="", $headers = array() ) {

        if(empty($url)) $url = FIREBASE_URL;
    
        $headers = array_merge(headers(), $headers);
    
        $ch = curl_init();
    
        if (!$ch)  {
            $curl_error = "Couldn't initialize a cURL handle";
            return false;
        }
    
        curl_setopt($ch, CURLOPT_URL,$url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
        //curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        //curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
    
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
    
        $curl_response = curl_exec($ch);
    
        if(curl_errno($ch))
            $curl_error = curl_error($ch);
    
        if ($curl_response == FALSE) {
            return false;
        }
        else {
            $curl_info = curl_getinfo($ch);
            //printr($curl_info);
            curl_close($ch);
            return $curl_response;
        }
    
    }
}