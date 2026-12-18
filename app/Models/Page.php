<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Trait\HasCustomFields;

class Page extends Model
{
    use HasFactory, SoftDeletes, HasCustomFields, HasUuids;
    protected $table = 'pages';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'name',
        'slug',
        'banner_image',
        'excerpt',
        'description',
        'template',
        'title',
        'enable_otp',
        'meta_description',
        'schema',
        'robots',
        'utm_campaign',
        'utm_source',
        'lead_type',
        'status',
        'created_at',
    ];

    public function uniqueIds(): array
    {
        return ['uuid']; // Tells Laravel to auto-generate a UUID for this column
    }
}