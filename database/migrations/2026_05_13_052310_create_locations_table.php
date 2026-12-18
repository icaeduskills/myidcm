<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name');
            $table->string('slug');
            $table->string('banner_image')->nullable();
            $table->text('excerpt')->nullable();
            $table->text('overview')->nullable();
            $table->text('opportunities')->nullable();
            $table->text('course_demand')->nullable();
            $table->text('insights')->nullable();
            $table->text('activities')->nullable();
            $table->json('faqs')->nullable();
            $table->integer('course_id')->nullable();
            $table->integer('city_id')->nullable();
            $table->string('template', 50)->default('default-template');
            $table->boolean('enable_otp')->default('1');
            $table->string('title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('schema')->nullable();
            $table->string('robots', 150)->default('index, follow');
            $table->string('canonical')->nullable();
            $table->string('utm_campaign', 100)->default('Google-Organic');
            $table->string('utm_source', 100)->default('SEO');
            $table->enum('status', ['0', '1'])->default('1');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
