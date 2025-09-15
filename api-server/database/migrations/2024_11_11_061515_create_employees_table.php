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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('name');  // Employee name
            $table->string('father_name')->nullable();  // Father's name
            $table->string('grand_fa_name')->nullable();  // Grandfather's name
            $table->text('original_address')->nullable();  // Original address
            $table->text('current_address')->nullable();  // Current address
            $table->string('dob')->nullable();  // Date of birth
            $table->string('blood_group', 3)->nullable();  // Blood group (e.g., 'O+', 'A-', etc.)
            $table->string('national_id')->nullable();  // National ID number
            $table->string('nationality')->nullable();  // Nationality
            $table->string('militery_status')->nullable();  // Military status (e.g., "Served", "Not Served")
            $table->string('image')->nullable();  // Path to the employee image
            $table->string('job_title')->nullable();  // Job title
            $table->string('position')->nullable();  // Position in the company
            $table->decimal('salary', 10, 2)->default(0)->nullable();  // Salary (use decimal for currency)
            $table->string('shift')->nullable();  // Work shift (e.g., "Morning", "Night")
            $table->string('contract_type')->nullable();  // Type of contract (e.g., "Full-time", "Part-time")
            $table->string('job_start_date')->nullable();  // Start date of the job
            $table->text('edu_description')->nullable();  // Education description
            $table->string('edu_level')->nullable();  // Education level (e.g., "Bachelor's", "Master's")
            $table->string('edu_field_of_study')->nullable();  // Field of study
            $table->string('edu_start_date')->nullable();  // Education start date
            $table->string('edu_end_date')->nullable();  // Education end date
            $table->string('facebook')->nullable();  // Facebook URL or username
            $table->string('whatsapp')->nullable();  // WhatsApp number
            $table->string('youtube')->nullable();  // YouTube URL or username
            $table->string('email')->unique();  // Email address (unique)
            $table->string('mobile')->unique();  // Mobile number (unique)
            $table->string('twitter')->nullable();  // Twitter handle or username
            $table->json('attachments')->nullable();  // Attachments (JSON data for file paths, etc.)
            $table->boolean('status')->default(true);
            $table->string('department')->default('')->nullable();
            $table->foreignId('created_user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
