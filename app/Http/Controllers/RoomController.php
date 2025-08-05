<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Image;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'summary' => 'required',
            'detail' => 'required',
        ]);
        $imagePath = $request->input('image'); 
        Room::create([
            'title' => $request->title,
            'price'=> $request->price,
            'summary' => $request->summary,
            'overview' => $request->overview,
            'beds' => $request->beds,
            'occupancy' => $request->occupancy,
            'extra_bed' => $request->extra_bed,
            'size' => $request->size,
            'detail' => $request->detail,
            'image' => $imagePath,
            
        ]);

            return redirect()
                ->route('admin.rooms')
                ->with('success', 'Room created successfully.');
        }


    public function data()
    {
         $rooms = Room::all();

        $data = $rooms->map(function ($room) {
            return [
                'id' => $room->id,
                'title' => $room->title,
                'summary' => $room->summary,
                'detail' => $room->detail,
                'image' => asset('upload/' . $room->image),
            ];
        });

        return response()->json(['data' => $data]);
    }

    public function show(Room $room)
{
    return view('accommodation-detail', compact('room'));
}

    public function update(Request $request, Room $room)
    {
        
         $imagePath = $request->input('image'); 
        $room->update([
            'title' => $request->input('title'),
            'price'=> $request->input('price'),
            'summary' => $request->input('summary'),
            'detail' => $request->input('detail'),
            'beds' => $request->input('beds'),
            'overview' => $request->input('overview'),
            'occupancy' => $request->input('occupancy'),
            'size' => $request->input('size'),
            'image' => $imagePath,
        ]);
        return redirect()->route('admin.rooms')
    ->with('success', 'Room updated successfully.');
    }

   public function edit(Room $room)
{
    return view('admin.room.edit-room', compact('room'));
}

    public function destroy(Room $room)
    {
        $room->delete(); // Delete the room

        return response()->json(['success' => true, 'message' => 'Room deleted successfully.']);
    }

    public function accommodation()
    {
        $rooms = Room::all(); // or paginate if needed
        return view('accommodation', compact('rooms'));
    }

    public function homepage() {
        $rooms = Room::latest()->take(3)->get();
        return view('welcome', compact('rooms'));
    }


}

