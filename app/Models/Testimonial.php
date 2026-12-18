<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class Testimonial extends Model
{
    use HasFactory, SoftDeletes, HasUuids;
    protected $table = 'testimonials';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'name',
        'featured_image',
        'course_id',
        'dasignation',
        'placed_at',
        'comment',
        'video',
        'status',
        'created_at'
    ];
    public function uniqueIds(): array
    {
        return ['uuid']; // Tells Laravel to auto-generate a UUID for this column
    }
}
