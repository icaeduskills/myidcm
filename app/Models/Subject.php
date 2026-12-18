<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Subject extends Model
{

    use HasFactory, SoftDeletes, HasUuids;
    protected $table = 'subjects';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'name',
        'slug',
        'description',
        'excerpt',
        'duration',
        'no_of_topic',
        'title',
        'meta_description',
        'schema',
        'robots',
        'utm_campaign',
        'utm_source',
        'enable_otp',
        'status',
        'created_at',
    ];
    public function uniqueIds(): array
    {
        return ['uuid']; // Tells Laravel to auto-generate a UUID for this column
    }
}
