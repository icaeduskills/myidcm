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
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('center_id')->nullable();
            $table->string('lead_owner')->nullable();
            // Personal Details
            $table->string('name');
            $table->date('dob');
            $table->string('mobile');
            $table->string('email');
            $table->string('state');
            $table->string('city');
            $table->string('other_city')->nullable();
            $table->text('address');
            $table->string('pincode');
            $table->string('occupation');
            $table->string('organisation')->nullable();

            // Guardian Details & Household Income
            $table->string('guardian_name');
            $table->string('guardian_contact');
            $table->string('guardian_occupation');
            $table->string('guardian_organisation')->nullable();
            $table->string('annual_income');

            // Academic & Computer Skills
            $table->json('academic')->nullable();
            $table->json('computer_skills')->nullable();

            // Work Experience
            $table->string('has_experience')->default('Fresher');
            $table->string('total_exp_years')->nullable();
            $table->string('total_exp_months')->nullable();
            $table->string('company_name')->nullable();
            $table->string('designation')->nullable();

            // Objectives & Career Aspirations
            $table->string('why_digital_marketing');
            $table->string('interested_for_job');
            $table->string('lead_source');

            // Batch & Timing Preferences
            $table->date('preferred_joining_date');
            $table->string('slot_day_type');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};
