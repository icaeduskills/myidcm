<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Review extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'reviews';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'uuid',
        'google_review_id',
        'place_id',
        'institute_id',
        'course_id',
        'model',
        'model_id',
        'author_name',
        'author_url',
        'author_email',
        'author_phone',
        'profile_photo_url',
        'rating',
        'badge',
        'course_tag',
        'review_text',
        'comment',
        'images',
        'relative_time_description',
        'review_time',
        'response_from_owner',
        'response_time',
        'likes_count',
        'source',
        'is_featured',
        'status',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $casts = [
        'images'        => 'array',
        'rating'        => 'float',
        'is_featured'   => 'boolean',
        'review_time'   => 'datetime',
        'response_time' => 'datetime',
    ];

    /**
     * Specify the UUID column name.
     */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    /**
     * Accessor for 'text' attribute (returns review_text or fallback to comment).
     */
    public function getTextAttribute()
    {
        return $this->review_text ?: $this->comment;
    }

    /**
     * Mutator for 'text' attribute (sets both review_text and comment).
     */
    public function setTextAttribute($value)
    {
        $this->attributes['review_text'] = $value;
        $this->attributes['comment'] = $value;
    }

    /**
     * Mutator for 'comment' attribute (syncs review_text as well).
     */
    public function setCommentAttribute($value)
    {
        $this->attributes['comment'] = $value;
        if (empty($this->attributes['review_text'])) {
            $this->attributes['review_text'] = $value;
        }
    }

    /**
     * Mutator for 'review_text' attribute (syncs comment as well).
     */
    public function setReviewTextAttribute($value)
    {
        $this->attributes['review_text'] = $value;
        if (empty($this->attributes['comment'])) {
            $this->attributes['comment'] = $value;
        }
    }

    /**
     * Relationship: Linked Center
     */
    public function institute()
    {
        return $this->belongsTo(Institute::class, 'institute_id');
    }

    /**
     * Relationship: Linked Course
     */
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    /**
     * Scope: Only active/approved reviews
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Scope: Only featured reviews
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', 1);
    }

    /**
     * Scope: Only reviews with attached images
     */
    public function scopeWithPhotos($query)
    {
        return $query->whereNotNull('images')
                     ->where('images', '!=', '[]')
                     ->where('images', '!=', 'null');
    }

    /**
     * Scope: Filter by source (e.g. google)
     */
    public function scopeSource($query, $source = 'google')
    {
        return $query->where('source', $source);
    }
}

