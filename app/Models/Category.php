<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = [
        'title',
        'slug',
        'description',
        'image'
    ];

    protected $hidden = [
        'deleted_at'
    ];

    public function tema ()
    {
        return $this->hasMany(\App\Models\Tema::class);
    }
}
