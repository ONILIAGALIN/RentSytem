<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Validator;
class UserController extends Controller
{
    /**
     * Create a User Account by registrations
     * @param Request
     * @return \Illuminate\Http\JsonResponse 
     */

     public function store (Request $request){
        $validator = Validator($request->all(), [
            "username" => "required|string|min:4|alpha_dash|unique:users|max:64",
            "email"=> "required|max:255|unique:users",
            "password"=> "required|confirmed|min:8|max:64|string|",
            "first_name" => "required|string|min:4",
            "middle_name" => "sometimes|string|max:64",
            "last_name"=> "required|string|max:64",
            "gender" => "required|string|in:Male,Female,Other",
            "contact_number" => "sometimes|string|max:11|min:11",
        ]);
        if ($validator->fails()){
            return $this->BadRequest($validator);
        }
        $validated = $validator->validated();
        
        $user = User::create($validator->safe()->only("username","email","password","role"));
        $user->profile()->create($validator->safe()->except("username","email","password","role"));
        $user->profile;
        return $this->Created($user, "Account has been Created!");
     }

     public function index (){
        return response()->json([
            "ok" => true,
            "data" => User::with("profile")->get(),
            "message" => "The user has been retrieved!"
        ],200);
     }

     public function update (Request $request, User $user){
        $validator = Validator($request->all(), [
             "username" => "required|string|min:4|alpha_dash|unique:users|max:64",
            "email"=> "required|max:255|unique:users",
            "password"=> "required|confirmed|min:8|max:64|string|",
            "first_name" => "required|string|min:4",
            "middle_name" => "sometimes|string|max:64",
            "last_name"=> "required|string|max:64",
            "gender" => "required|string|in:Male,Female,Other",
            "contact_number" => "sometimes|string|max:11|min:11",
        ]);

        if ($validator->fails()){
            return $this->BadRequest($validator);
        }

        $user_input = $validator->safe()->only(["username","email","password","role"]);
        $profile_input = $validator->safe()->except(["username","email","password","role"]);
        $user->update($user_input);
        $user->profile()->update($profile_input);
        $user->profile;

        return response()->json([
            'ok'=> true,
            'message' => 'User Info has been Updated',
            'data' => $user
        ],200);
    }
    /**
     * Soft delete a user
     * @param $userId
     * @return \Illuminate\Http\JsonResponse
     */
    public function softDeleteUser($userId)
    {
        $user = User::findOrFail($userId);
        $user->delete();

        return response()->json(
            [
                'ok' =>true,
                'message' => 'User soft deleted successfully']);
    }

    /**
     * Restore a soft deleted user
     * @param $userId
     * @return \Illuminate\Http\JsonResponse
     */
    public function restoreUser($userId)
    {
        $user = User::withTrashed()->findOrFail($userId);
        $user->restore();

        return response()->json(['ok' => true, 'message' => 'User restored successfully']);
    }

    /**
     * Force delete a user
     * @param $userId
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($userId)
    {
        $user = User::withTrashed()->findOrFail($userId);
        $user->forceDelete();

        return response()->json(['message' => 'User permanently deleted']);
    }

    /**
     * Display all soft-deleted users.
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSoftDeletedUsers()
{
    $data = User::onlyTrashed()->get(); // Fetch only soft-deleted users

    if ($data->isEmpty()) {
        return response()->json(['message' => 'No soft deleted users found'], 404);
    }

    return response()->json($data, 200);
}
}
