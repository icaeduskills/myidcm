<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Trait\HasCustomFields;

class Institute extends Model
{
    use HasFactory, SoftDeletes, HasUuids,HasCustomFields;
    protected $table = 'institutes';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'uuid',
        'code',
        'name',
        'title',
        'slug',
        'banner_image',
        'featured_image',
        'excerpt',
        'description',
        'highlights',
        'email',
        'mobile',
        'whatsapp',
        'address',
        'gmap_location',
        'place_id',
        'review_widget',
        'courses',
        'state_id',
        'city_id',
        'district',
        'pincode',
        'center_pincode',
        'zone',
        'lat',
        'lng',
        'faqs',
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
