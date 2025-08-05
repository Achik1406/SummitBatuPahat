<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ImageController extends Controller
{
    // Add image to the storage disk.
    public function apiUploadFile(Request $request)
{
    if (!$request->hasFile('file')) {
        return response()->json(['error' => 'No file uploaded.'], 400);
    }

    $uploadedFiles = $request->file('file');
    $files = is_array($uploadedFiles) ? $uploadedFiles : [$uploadedFiles]; // ✅ Fix here

    $name = [];
    $original_name = [];

    foreach ($files as $file) {
        if (!$file->isValid()) continue;

        $image = uniqid() . time() . '.' . $file->getClientOriginalExtension();
        $destinationPath = public_path() . '/upload/';
        $file->move($destinationPath, $image);
        $name[] = $image;
        $original_name[] = $file->getClientOriginalName();
    }

    if (empty($name)) {
        return response()->json(['error' => 'Upload failed.'], 422);
    }

    return response()->json([
        'name'          => $name,
        'original_name' => $original_name,
        'path'          => 'upload/' . $name[0] // only first file returned for single image use
    ]);
}

}
