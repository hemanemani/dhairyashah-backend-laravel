<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('heading')->nullable();
            $table->text('description')->nullable();
            $table->string('designation')->nullable();
            $table->string('home_img_url')->nullable();

            $table->string('about_heading')->nullable();
            $table->text('about_desc')->nullable();

            $table->string('about_sub_one_heading')->nullable();
            $table->text('about_sub_one_desc')->nullable();
            $table->string('about_sub_second_heading')->nullable();
            $table->text('about_sub_second_desc')->nullable();
            $table->string('about_sub_third_heading')->nullable();
            $table->text('about_sub_third_desc')->nullable();

            $table->string('about_img_url')->nullable();

            $table->string('project_heading')->nullable();
            $table->text('project_desc')->nullable();

            $table->string('project_sub_one_heading')->nullable();
            $table->text('project_sub_one_desc')->nullable();
            $table->string('project_sub_one_img_url')->nullable();

            $table->string('project_sub_second_heading')->nullable();
            $table->text('project_sub_second_desc')->nullable();
            $table->string('project_sub_second_img_url')->nullable();

            $table->string('insights_heading')->nullable();
            $table->text('insights_desc')->nullable();

            $table->string('insights_sub_one_heading')->nullable();
            $table->text('insights_sub_one_desc')->nullable();
            $table->string('insights_sub_one_img_url')->nullable();

            $table->string('insights_sub_second_heading')->nullable();
            $table->text('insights_sub_second_desc')->nullable();
            $table->string('insights_sub_second_img_url')->nullable();

            $table->string('insights_sub_third_heading')->nullable();
            $table->text('insights_sub_third_desc')->nullable();
            $table->string('insights_sub_third_img_url')->nullable();

            $table->string('contact_heading')->nullable();
            $table->text('contact_description')->nullable();
            $table->string('contact_sub_heading')->nullable();
            $table->text('contact_sub_description')->nullable();
            $table->string('email')->nullable();

            $table->string('instagram')->nullable();
            $table->string('facebook')->nullable();
            $table->string('linkedin')->nullable();

            $table->string('statement_heading')->nullable();
            $table->text('statement_description')->nullable();
            $table->json('statement_testimonial')->nullable();

            $table->string('meta_title')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->text('meta_description')->nullable();

            $table->string('favicon_url')->nullable();
            $table->string('theme')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
