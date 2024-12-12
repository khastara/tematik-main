<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Sanctum\HasApiTokens;

class Banner extends Model
{
    use HasApiTokens, HasFactory;
    use SoftDeletes;
    protected $fillable = [
        'title',
        'link',
        'image'
    ];

    protected $hidden = [
        'deleted_at'
    ];
}
