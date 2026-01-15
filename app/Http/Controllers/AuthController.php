<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Validator;
class AuthController extends Controller
{

    /**
     * Creates a User and Profile Data
     * @param Request
     * @return \Illuminate\Http\JsonResponse
     * 
     */
    public function register(Request $request){
        $validator = Validator::make($request->all(),[
            "username" => "required|string|min:4|alpha_dash|unique:users|max:64",
            "email"=> "required|max:255|unique:users",
            "password"=> "required|confirmed|min:8|max:64|string|",
            "first_name" => "required|string|min:4",
            "middle_name" => "sometimes|string|max:64",
            "last_name"=> "required|string|max:64",
            "gender" => "required|string|in:Male,Female,Other",
            "contact_number" => "sometimes|string|max:11|min:11",
        ]);

        if($validator->fails()){
            return $this->BadRequest($validator);
        }

        $validated = $validator->validated();
        
        $user = User::create($validator->safe()->only("username","email","password","role"));
        //User::create([
        //    "name" => $validated ["name"],
        //    "email"=> $validated ["email"],
        //    "password"=> $validated ["password"],
        //]);
        $user->profile()->create($validator->safe()->except("username","email","password","role"));
        $user->profile;
        return $this->Created($user, "Account has been Created!");
    }

    /**
     * Attempt to authenticate username and password
     * @param \Illuminate\Http\Request $equest
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $equest){
        $validator = validator(request()->all(),[
            "username" => "required",
            "password" => "required"
        ]);

        if($validator->fails()){
            return $this->BadRequest($validator, "All Fields are required!");
        }

        $validated = $validator->validated(); //Allowing the user to user for login either username or email
        if(!Auth()->attempt([ 
            filter_var($validated ["username"], FILTER_VALIDATE_EMAIL) ? "email" : "username" => $validated["username"],
            "password"=> $validated ['password'] 
        ])){
            //this is the code for Invalid Credentials
            return $this->Unauthorized("Invalid Credentials!");
        }

        $user = auth()->user();
        $user->profile;

        $token = $user->createToken("api")->accessToken;

        return $this->Ok([
            "user" => $user,
            "token"=> $token,
        ], "Logged in Success!");
    }

    //Token

    public function checkToken(Request $request){
        $user = $request->user();
        $user->profile;

        return $this->Ok($user, "Valid Token");
    }
}

