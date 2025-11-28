<?php

namespace App\Http\Controllers\Api\v2;

use App\Http\Controllers\Controller;
use App\Models\Cities;
use App\Models\CardModel;
use Illuminate\Http\Request;
use Validator;
use App\Models\User;
use App\Models\RequestReceived;


class CardController extends Controller
{
    public function add_card(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = (object) [];
        $redirectUrl = '';
        $validator = Validator::make($request->all(), [
           'access_token' => 'required',
            'name' => 'required',
            'card_number' => 'required',
            'expiry' => 'required',
        ]);
        if ($validator->fails()) {
            $status = (string) 0;
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {

            $user_id = $this->validateAccesToken($request->access_token);

           
            CardModel::create([
                'user_id' => $user_id,
                'card_number' => $request->card_number,
                'name' => $request->name,
                'expiry' => $request->expiry,
            ]);
            $status = "1";
            $message = "Card added successfully";
        }
        return response()->json([
            'status' => (string) $status,
            'message' => $message,
            'errors' => $errors,
            'oData' => [],
        ], 200);
    }
    public function my_cards(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = (object) [];
        $redirectUrl = '';
        $validator = Validator::make($request->all(), [
            'access_token' => 'required',
        ]);
        if ($validator->fails()) {
            $status = (string) 0;
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {

            $user_id = $this->validateAccesToken($request->access_token);

            $datamain = CardModel::orderBy('id','desc')
            ->where('user_id',$user_id)->get();
           
            $status = "1";
            $message = "Data fetched successfully";
        }
        return response()->json([
            'status' => (string) $status,
            'message' => $message,
            'errors' => $errors,
            'oData' => convert_all_elements_to_string($datamain),
        ], 200);
    }
    public function my_card_details(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = (object) [];
        $redirectUrl = '';
        $validator = Validator::make($request->all(), [
            'access_token' => 'required',
            'id' => 'required',
        ]);
        if ($validator->fails()) {
            $status = (string) 0;
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {

            $user_id = $this->validateAccesToken($request->access_token);

            $datamain = CardModel::where('id',$request->id)
            ->where('user_id',$user_id)->first();

          
            $status = "1";
            $message = "Data fetched successfully";
        }
        return response()->json([
            'status' => (string) $status,
            'message' => $message,
            'errors' => $errors,
            'oData' => convert_all_elements_to_string($datamain->toArray()),
        ], 200);
    }
    private function validateAccesToken($access_token)
    {

        $user = User::where(['user_access_token' => $access_token])->get();

        if ($user->count() == 0) {
            http_response_code(401);
            echo json_encode([
                'status' => (string) 0,
                'message' => login_message(),
                'oData' => (object) array(),
                'errors' => (object) [],
            ]);
            exit;
        } else {
            $user = $user->first();
            if ($user->active == 1) {
                return $user->id;
            } else {
                http_response_code(401);
                echo json_encode([
                    'status' => (string) 0,
                    'message' => login_message(),
                    'oData' => (object) array(),
                    'errors' => (object) [],
                ]);
                exit;
                return response()->json([
                    'status' => (string) 0,
                    'message' => login_message(),
                    'oData' => (object) array(),
                    'errors' => (object) [],
                ], 401);
                exit;
            }
        }
    }

    public function set_card_default(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = (object) [];
        $redirectUrl = '';
        $validator = Validator::make($request->all(), [
           'access_token' => 'required',
           'id' => 'required',
        ]);
        if ($validator->fails()) {
            $status = (string) 0;
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {

            $user_id = $this->validateAccesToken($request->access_token);
            CardModel::where('user_id',$user_id)->update(['default'=>0]);

            $datains = CardModel::find($request->id);
            $datains->default = 1;
            $datains->save();

            $status = "1";
            $message = "set deafult successfully";
           
            
        }
        return response()->json([
            'status' => (string) $status,
            'message' => $message,
            'errors' => $errors,
            'oData' => [],
        ], 200);
    }

    public function delete_card(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = (object) [];
        $redirectUrl = '';
        $validator = Validator::make($request->all(), [
           'access_token' => 'required',
           'id' => 'required',
        ]);
        if ($validator->fails()) {
            $status = (string) 0;
            $message = "Validation error occured";
            $errors = $validator->messages();
        } else {

            $user_id = $this->validateAccesToken($request->access_token);
            
            CardModel::find($request->id)->delete();
            $status = "1";
            $message = "Card deleted successfully";
           
            
        }
        return response()->json([
            'status' => (string) $status,
            'message' => $message,
            'errors' => $errors,
            'oData' => [],
        ], 200);
    }
}