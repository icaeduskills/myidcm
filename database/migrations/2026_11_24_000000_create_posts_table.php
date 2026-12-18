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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->string('post_id')->nullable()->index(); // Local post ID e.g. 123456789
            $table->string('google_post_id')->nullable()->index(); // Alias for post_id
            $table->string('name')->nullable()->index(); // accounts/{acc}/locations/{loc}/localPosts/{id}
            $table->string('account_id')->nullable()->index();
            $table->string('location_id')->nullable()->index();
            $table->string('place_id')->nullable()->index(); // Associated with institutes.place_id
            $table->unsignedBigInteger('institute_id')->nullable()->index(); // Associated with institutes.id
            $table->string('centre_title')->nullable();

            // Post content
            $table->string('language_code', 10)->default('en');
            $table->longText('summary')->nullable(); // Main post body / message
            $table->string('topic_type', 50)->default('STANDARD')->index(); // STANDARD, EVENT, OFFER, ALERT
            $table->string('state', 50)->default('LIVE')->index(); // LIVE, PROCESSING, REJECTED
            $table->text('search_url')->nullable(); // Google search link for post

            // Call to Action
            $table->json('call_to_action')->nullable();
            $table->string('cta_action_type', 50)->nullable()->index(); // BOOK, ORDER, SHOP, LEARN_MORE, SIGN_UP, CALL
            $table->text('cta_url')->nullable();

            // Special Post payloads (Event / Offer)
            $table->json('event')->nullable();
            $table->json('offer')->nullable();

            // Media
            $table->json('media')->nullable(); // Array of media photos / videos
            $table->text('featured_image')->nullable(); // Primary photo URL for quick frontend rendering

            // Google Timestamps
            $table->timestamp('create_time')->nullable();
            $table->timestamp('update_time')->nullable();

            // Metadata & raw API response
            $table->json('raw')->nullable();
            $table->string('source', 50)->default('google')->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->tinyInteger('status')->default(1)->index(); // 1 = active/published, 0 = hidden

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
