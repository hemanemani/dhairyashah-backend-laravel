<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class SiteSetting extends Model
{
    protected $table = 'site_settings';
    
    protected $fillable = [
        'heading', 'description', 'designation', 'home_img_url',
        'about_heading', 'about_desc',
        'about_sub_one_heading', 'about_sub_one_desc',
        'about_sub_second_heading', 'about_sub_second_desc',
        'about_sub_third_heading', 'about_sub_third_desc',
        'about_img_url',
        'project_heading', 'project_desc', 'projects',
        'project_sub_one_heading', 'project_sub_one_desc', 'project_sub_one_img_url',
        'project_sub_second_heading', 'project_sub_second_desc', 'project_sub_second_img_url',
        'insights_heading', 'insights_desc',
        'insights_sub_one_heading', 'insights_sub_one_desc', 'insights_sub_one_img_url',
        'insights_sub_second_heading', 'insights_sub_second_desc', 'insights_sub_second_img_url',
        'insights_sub_third_heading', 'insights_sub_third_desc', 'insights_sub_third_img_url',
        'contact_heading', 'contact_description', 'contact_sub_heading', 'contact_sub_description', 'email',
        'instagram', 'facebook', 'linkedin',
        'statement_heading', 'statement_description', 'statement_testimonial',
        'meta_title', 'meta_keywords', 'meta_description',
        'favicon_url', 'theme','project_sub_one_url','project_sub_second_url'
    ];
    protected $casts = [
        'statement_testimonial' => 'array',
        'projects' => 'array',
    ];
}
