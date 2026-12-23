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
        Schema::create('portfolio_settings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('short_name');
            $table->string('role');
            $table->string('tagline')->nullable();
            $table->string('current_position')->nullable();
            $table->text('summary')->nullable();
            $table->string('location')->nullable();
            $table->string('phone')->nullable();
            $table->string('phone_digits')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('email')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('portfolio_url')->nullable();
            $table->string('resume_url')->nullable();
            $table->string('avatar_path')->nullable();
            $table->string('degree_badge')->nullable();
            $table->string('footer_subtitle')->nullable();
            $table->json('about_paragraphs')->nullable();
            $table->json('hard_skills')->nullable();
            $table->json('soft_skills')->nullable();
            $table->string('education_degree')->nullable();
            $table->string('education_institution')->nullable();
            $table->string('education_period')->nullable();
            $table->string('education_gpa')->nullable();
            $table->text('education_final_project')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portfolio_settings');
    }
};
