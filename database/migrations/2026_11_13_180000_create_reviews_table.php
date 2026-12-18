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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->string('google_review_id')->nullable()->index();
            $table->string('place_id')->nullable()->index();
            $table->unsignedBigInteger('institute_id')->nullable()->index();
            $table->unsignedBigInteger('course_id')->nullable()->index();
            $table->string('model')->nullable()->index();
            $table->unsignedBigInteger('model_id')->nullable()->index();

            // Reviewer information
            $table->string('author_name');
            $table->text('author_url')->nullable();
            $table->string('author_email')->nullable();
            $table->string('author_phone')->nullable();
            $table->text('profile_photo_url')->nullable();
            $table->decimal('rating', 2, 1)->default(5.0);
            $table->string('badge')->nullable(); // e.g. 'Local Guide · 14 reviews' or 'Verified Student'
            $table->string('course_tag')->nullable(); // e.g. 'Certified Industrial Accountant (CIA)'

            // Review content & media
            $table->longText('review_text')->nullable();
            $table->longText('comment')->nullable(); // alias for review_text
            $table->json('images')->nullable(); // attached review images array
            $table->string('relative_time_description')->nullable(); // e.g. '2 weeks ago'
            $table->timestamp('review_time')->nullable();

            // Response from Business Owner
            $table->text('response_from_owner')->nullable();
            $table->timestamp('response_time')->nullable();

            // Metadata & status
            $table->integer('likes_count')->default(0);
            $table->string('source')->default('google'); // 'google', 'website', 'facebook', 'manual'
            $table->boolean('is_featured')->default(false)->index();
            $table->tinyInteger('status')->default(1)->index(); // 1 = published/active, 0 = pending/hidden

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};

