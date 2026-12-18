<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Trait\HasCustomFields;

class Course extends Model
{
    use HasFactory, SoftDeletes, HasCustomFields, HasUuids;
    protected $table = 'courses';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'name',
        'subjects',
        'title',
        'slug',
        'course_video_title',
        'course_video_link',
        'course_video_image',
        'banner_image',
        'featured_image',
        'description',
        'excerpt',
        'duration',
        'no_of_module',
        'highlights',
        'number_of_enrolled',
        'number_of_rating',
        'faqs',
        'blog',
        'enable_otp',
        'meta_description',
        'schema',
        'robots',
        'utm_campaign',
        'utm_source',
        'status',
        'created_at',
    ];

    public function uniqueIds(): array
    {
        return ['uuid']; // Tells Laravel to auto-generate a UUID for this column
    }
}
