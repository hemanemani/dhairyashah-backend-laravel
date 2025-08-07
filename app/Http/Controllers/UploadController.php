<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;


class UploadController extends Controller
{
    public function index()
    {

        $files = Storage::disk('public')->files('uploads/site_settings');
        $images = collect($files)->map(function ($file) {
            return [
                'name' => basename($file),
                'url' => asset(Storage::url($file)),
            ];
        });
        return response()->json($images);
    }
    public function destroy($filename)
    {
        $path = 'uploads/site_settings/' . $filename;

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
            return response()->json(['message' => 'Image deleted']);
        }

        return response()->json(['message' => 'Image not found'], 404);
    }



}
