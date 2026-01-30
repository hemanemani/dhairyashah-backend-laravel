<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Log;


class SiteSettingController extends Controller
{   
    public function home()
{
    $settings = SiteSetting::first();
    return response()->json($settings);
}

    public function index(){
        $site_settings = SiteSetting::latest()->first();
        return response()->json($site_settings);
    }
    public function update(Request $request)
    {
        $settings = SiteSetting::firstOrCreate(['id' => 1]);

        $fileFields = ['home_img_url', 'about_img_url', 'project_sub_one_img_url', 'project_sub_second_img_url', 'insights_sub_one_img_url', 'insights_sub_second_img_url', 'insights_sub_third_img_url', 'favicon_url'];
        $responseData = [];

        // Handle file uploads
        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('uploads/site_settings', $filename, 'public');
                $settings->$field = asset('storage/' . $path);
            }
        }

        // Handle dynamic project image uploads (project_img_0, project_img_1, etc.)
        foreach ($request->allFiles() as $field => $file) {
            if (strpos($field, 'project_img_') === 0) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('uploads/site_settings', $filename, 'public');
                $uploadedUrl = asset('storage/' . $path);
                
                // Return the uploaded URL in the response for this specific field
                $responseData[$field] = $uploadedUrl;
            }
        }

        // Handle special case for projects JSON field
        if ($request->has('projects')) {
            $projects = $request->input('projects');
            // If projects is a string (JSON), decode it; if it's already an array, use it directly
            if (is_string($projects)) {
                $decoded = json_decode($projects, true);
                $settings->projects = $decoded !== null ? $decoded : [];
            } else {
                $settings->projects = $projects;
            }
        }

        // Handle all other fields
        foreach ($request->all() as $key => $value) {
            if (in_array($key, $settings->getFillable()) && !$request->hasFile($key) && $key !== 'projects') {
                $settings->$key = $value;
            }
        }

        $settings->save();

        $response = [
            'message' => 'Site settings updated successfully.',
            'data' => $settings->toArray()
        ];

        // Add uploaded project image URLs to response if they exist
        if (!empty($responseData)) {
            $response['data'] = array_merge($response['data'], $responseData);
        }

        return response()->json($response);
    }

}
