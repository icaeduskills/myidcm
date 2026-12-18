<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Trait\HasCustomFields;

class Location extends Model
{
    use HasFactory, SoftDeletes, HasCustomFields, HasUuids;
    protected $table = 'locations';
    protected $primaryKey = 'id';
    protected $fillable = [
        'uuid',
        'name',
        'slug',
        'banner_image',
        'excerpt',
        'overview',
        'course_demand',
        'opportunities',
        'insights',
        'activities',
        'faqs',
        'course_id',
        'course_type_id',
        'city_id',
        'template',
        'enable_otp',
        'title',
        'meta_description',
        'schema',
        'robots',
        'status',
        'created_at',
    ];

    public function uniqueIds(): array
    {
        return ['uuid']; // Tells Laravel to auto-generate a UUID for this column
    }
}
