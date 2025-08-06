<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meetingevent;
use App\Models\Image;

class MeetingEventController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'price' => 'required',
            'detail' => 'required',
        ]);
        $imagePath = $request->input('image'); 
        MeetingEvent::create([
            'title' => $request->title,
            'price'=> $request->price,
            'detail' => $request->detail,
            'filepath' => $imagePath,
            
        ]);

            return redirect()
                ->route('admin.meetings')
                ->with('success', 'package created successfully.');
    }
}