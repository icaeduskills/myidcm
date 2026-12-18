<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Trait\HasCustomFields;
class Faq extends Model
{
    use HasFactory, SoftDeletes, HasCustomFields,HasUuids;
    protected $table = 'faqs';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id','question','answer','category_id','status','created_at'
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}