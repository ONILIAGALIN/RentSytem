<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Room;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
class PaymentController extends Controller
{
    public function rent (Request $request){
        $validator = Validator::make($request->all(), [
          "start_date" => "required|date",
          "number_of_months" => "required|int|min:1|max:999",
          "room_id" => "required|exists:rooms,id"
        ]);
        if($validator->fails()){
            return $this->BadRequest($validator);
        }
        $validated = $validator->validated();
        $room = Room::find($validated["room_id"]);
        $payment = Payment::create([
          "leased_until" => (new Carbon($validated['start_date']))->addMonths((int) $validated['number_of_months']),
          "start_date" => $validated['start_date'],
          "user_id" => $request->user()->id,
          "room_id" => $validated["room_id"],
          "amount" => $validated["number_of_months"] * $room->price,
        ]);
        return $this->Created($payment, "Payment is pending, wait for the landlord to approve.");
      }
    
      public function utilities(Request $request){
        if($request->user()->role_id == "admin"){
          $payments =  Payment::where("type", 2)->with("profile")->get();
          foreach($payments as $payment){
            $payment->room;
          }
        }
        else{
          $payments = $request->user()->payments()->where("type", 2)->with("profile")->get();
          foreach($payments as $payment){
            $payment->room;
          }
        }
        return response()->json([
          'ok' => true,
          'data' => $payments,
          'message' => 'Utility List has been Retrived!.'
        ],200);
      }
    
      public function storeUtilities(Request $request){
        if($request->user()->role_id !== "admin"){
          return response()->json([
            'ok' => false,
            'message' => "Forbidden!"
          ], 400);
        }
        $validator = Validator::make($request->all(), [
          "room_id" => "required|exists:rooms,id",
          "user_id" => "required|exists:users,id",
          "payment_method" => "sometimes|in:Cash,Gcash",
          "receipt" => "sometimes|string|max:255",
          "reference_id" => "sometimes|string|max:255",
          "label" => "required|string|max:255",
          "amount" => "required|numeric|min:0"
        ]);
    
        if($validator->fails()){
          return response()->json([
            "ok" => false,
            "message" => "Request didn't pass the validation",
            "errors" => $validator->errors()
          ], 400);
        }
    
        $validated = $validator->validated();
    
        $validated['type'] = 2;
        $validated['status'] = 2;
    
        $utility = Payment::create($validated);
    
        return response()->json([
          "ok" => true,
          "message" => "Utility payment has been filed",
          "data" => $utility
        ], 200);
    
      }
      
      public function index(Request $request){
        if($request->user()->role_id === "admin"){
          $payments =  Payment::where("type", 1)->with("profile")->get();
          foreach($payments as $payment){
            $payment->room;
          }
        }
        else{
          $payments = $request->user()->payments()->where("type", 1)->with("profile")->get();
          foreach($payments as $payment){
            $payment->room;
          }
        }
        return response()->json([
          'ok' => true,
          'data' => $payments,
          'message' => 'Payments List has been Retrived!.'
        ],200);
      }
    
      public function update (Request $request, Payment $payment){
        $validator = Validator::make($request->all(), [
          "start_date" => "sometimes|date",
          "number_of_months" => "sometimes|int|min:6|max:999",
          "user_id" => "sometimes|exists:users,id",
          "room_id" => "sometimes|exists:rooms,id",
          "payment_method" => "sometimes|in:Cash,Gcash",
          "receipt" => "sometimes|string|max:255",
          "reference_id" => "sometimes|string|max:255",
        ]);
        if($validator->fails()){
            return $this->BadRequest($validator);
        }
        $validated = $validator->validated();
        $room = Room::find($validated["room_id"]);
        $payment = Payment::update([
          "leased_until" => (new Carbon($validated['start_date']))->addMonths($validated['number_of_months']),
          "start_date" => $validated['start_date'],
          "user_id" => $validated["user_id"],
          "room_id" => $validated["room_id"],
          "amount" => $validated["number_of_months"] * $room->price,
        ]);
        return $this->Created($payment, "Payment has been created!");
      }
    
      
      public function destroy(Request $request, Payment $payment){
        $payment->delete();
        return response()->json([
            'ok' => true,
            'message' => 'payment has been Deleted!.'
        ]);
      }
    
      public function approve(Request $request, Payment $payment){
        if($request->user()->role_id !== "admin"){
          return response()->json([
            "ok" => false,
            "message" => "Forbidden!"
          ], 403);
        }
    
    
        $payment->status = 2;
        $payment->room->status = 2;
        $payment->room->save();
        $payment->save();
    
        Payment::where("type", 1)->where("room_id", $payment->room_id)->where("status", 1)->update(['status' =>  3]);
    
        return response()->json([
          'ok' => true,
          'data' => $payment,
          'message' => 'Payment has been approved.'
        ],200);
    
      }
      public function reject(Request $request, Payment $payment){
        if($request->user()->role_id !== "admin"){
          return response()->json([
            "ok" => false,
            "message" => "Forbidden!"
          ], 403);
        }
    
    
        $payment->status = 3;
        $payment->save();
    
        return response()->json([
          'ok' => true,
          'data' => $payment,
          'message' => 'Payment has been rejected.'
        ],200);
    
      }
}
