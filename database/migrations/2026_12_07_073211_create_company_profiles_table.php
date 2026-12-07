<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_profiles', function (Blueprint $table) {
            $table->id();
            $table->text('about_tagline');
            $table->string('company_name');
            $table->text('head_office_address');
            $table->text('fourth_studio_address')->nullable();
            $table->string('foundation_date');
            $table->string('capital');
            $table->string('capital_composition');
            $table->string('president');
            $table->json('associated_companies')->nullable();
            $table->string('banner_title');
            $table->string('banner_subtitle');
            $table->text('banner_description');
            $table->string('slide_1_title');
            $table->string('slide_1_image');
            $table->string('slide_2_title');
            $table->string('slide_2_image');
            $table->string('slide_3_title');
            $table->string('slide_3_image');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_profiles');
    }
};