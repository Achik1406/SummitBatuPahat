<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Models\Image;

class GalleryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required'
        ]);

        $imagePath = $request->input('image'); 

        Gallery::create([
            'category' => $request->category,
            'filename' => $imagePath
        ]);




         return redirect()
                ->route('admin.gallery')
                ->with('success', 'Image upload successfully.');
    }

    public function update(Request $request, Gallery $gallery)
    {
        
        $imagePath = $request->input('filename'); 
        $gallery->update([
                'category' => $request->input('category'),
                'filename' => $imagePath,
            ]);
            return redirect()->route('admin.gallery')
    ->with('success', 'Image updated successfully.');
    }

   public function edit(Gallery $gallery)
{
    return view('admin.gallery.edit-gallery', compact('gallery'));
}


    public function data()
    {
         $gallery = Gallery::all();

        $data = $gallery->map(function ($gallery) {
            return [
                'id' => $gallery->id,
                'category' => $gallery->category,
                'filename' => asset($gallery->filename),
            ];
        });

        return response()->json(['data' => $data]);
    }

     public function destroy(Gallery $gallery)
    {
        $gallery->delete(); // Delete the room

        return response()->json(['success' => true, 'message' => 'Image deleted successfully.']);
    }

     public function gallery()
    {
        $hiTea = Gallery::where('category', 'hi-tea')->get();
        $room = Gallery::where('category', 'room')->get();
        $meeting = Gallery::where('category', 'meeting-event')->get();
        $other = Gallery::where('category', 'other')->get();

        return view('gallery', compact('hiTea', 'room', 'meeting', 'other'));
    }

}
