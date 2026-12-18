<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class FaqCategory extends Model
{
    use HasFactory, SoftDeletes, HasUuids;
    protected $table = 'faq_categories';
    protected $primaryKey = 'id';

    protected $fillable = [
        'uuid',
        'name',
        'slug',
        'description',
        'banner_image',
        'enable_otp',
        'meta_title',
        'meta_description',
        'schema',
        'robots',
        'canonical',
        'utm_campaign',
        'utm_source',
        'status',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }
    public function faqs()
    {
        return $this->hasMany(Faq::class, 'category_id', 'id')->where('status', 1);
    }
}
