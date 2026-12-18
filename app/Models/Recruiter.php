<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Trait\HasCustomFields;

class Recruiter extends Model
{
    use HasFactory, HasCustomFields;
    protected $table = 'recruiters';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'id','featured_image','name','status','created_at'
    ];
}
