<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
class RoomController extends Controller
{
    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'number' => "required|string|unique:rooms",
            'description' =>"required|max:255|string",
            'type' => "required|integer|min:1|max:3",
            'price' => "required|numeric|min:0",
            'image' => "required|mimes:jpeg,jpg,png|file|max:32000"
        ]);
        if($validator->fails()){
            return response()->json([
                'ok' => false,
                'errors' => $validator->errors(),
                'message' => "Request Didn't pass the Validation!."          
            ],400);
        }
        $validated = $validator->validated();
        if(isset($validated['image'])){
          $image = $request->file("image");
        }
        $room = Room::create([
          'number' => $validated['number'],
          'description' => $validated['description'],
          'type' => $validated['type'], 
          'price' => $validated['price'],
          'extension' => isset($image) ? $image->getClientOriginalExtension() : null
        ]);
    
        if(isset($validated['image'])){
          $image->move(public_path('storage/uploads/rooms'),  $room->id. '.' .  $image->getClientOriginalExtension());
          // Storage::put('/uploads/rooms/' . $room->id. '.' .  $image->getClientOriginalExtension(), $image);
        }
    
        Cache::forget("rooms");
        return response()->json([
            'ok' => true,
            'data' => $room,
            'message' =>"Room has been created!."
        ],201);
      }
    
      public function index(){
        $rooms = Room::with("payments")->get();
        foreach($rooms as $room){
          $room->isAvailable =  $room->payments()->where("status", 2)->get()->count() !== 0 ? now()->isAfter($room->payments()->where("status", 2)->get()->last()->leased_until) : true;
        }
        return response()->json([
          'ok' => true,
          'data' => $rooms,
          'message' => 'Room List has been Retrived!.'
        ],201);
      }
    
      public function update (Request $request, Room $room){
        $validator = Validator::make($request->all(), [
          'number' => "sometimes|string|unique:rooms,number," . $room->id,
          'description' =>"sometimes|max:255|string",
          'type' => "sometimes|integer|min:1|max:3",
          'price' => "sometimes|numeric|min:0",
          'status' => "sometimes|min:0|max:3|integer",
          'image' => "sometimes|mimes:jpeg,jpg,png|file|max:32000"
        ]);
        if($validator->fails()){
            return response()->json([
                'ok' => false,
                'message' => "Request Didn't pass the validation!.",
                'error' => $validator->errors()
            ], 400);
        }
        $validated = $validator->validated();
        if(isset($validated['image'])){
          $image = $request->file("image");
          $validated['extension'] =  isset($image) ? $image->getClientOriginalExtension() : null;
          unset($validated['image']);
        }
        $room->update($validated);
        if(isset($image)){
          $image->move(public_path('storage/uploads/rooms'),  $room->id. '.' .  $image->getClientOriginalExtension());
          // Storage::put('/uploads/rooms/' . $room->id. '.' .  $image->getClientOriginalExtension(), $image);
        }
        return response()->json([
            'ok' => true,
            'data' => $room,
            'messsage' => 'Room has been Updated.'
        ]);
    }
    public function destroy(Request $request, Room $room){
      $room->delete();
      return response()->json([
          'ok' => true,
          'message' => 'Room has been Deleted!.'
      ]);
    }
}
