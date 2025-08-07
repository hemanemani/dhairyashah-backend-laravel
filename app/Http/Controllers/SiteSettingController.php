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


        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('uploads/site_settings', $filename, 'public');
                $settings->$field = asset('storage/' . $path);
            }
        }

        foreach ($request->all() as $key => $value) {
            if (in_array($key, $settings->getFillable()) && !$request->hasFile($key)) {
                $settings->$key = $value;
            }
        }

        $settings->save();

        return response()->json([
            'message' => 'Site settings updated successfully.',
            'data' => $settings
        ]);
    }

}
