<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Sanctum\HasApiTokens;

class Tema extends Model
{
    use HasApiTokens, HasFactory;
    use SoftDeletes;

    protected $table = 'tema';
    protected $fillable = [
        'name',
        'path',
        'description',
        'address',
        'category_id',
        'pattern_1',
        'pattern_2',
        'color_1',
        'color_2',
        'sub_info',
        'add_info',
        'image',
        'bg_banner',
        'email',
        'twitter',
        'web_title',
        'active',
        'tokoh',
        'ig',
        'fb',
        'youtube'
    ];

    public function organizations()
    {
        return $this->belongsToMany(Organization::class, 'tema_organization', 'tema_id', 'organization_id');
    }

    public function konten ()
    {
        return $this->hasMany(\App\Models\Konten::class);
    }

    public function category ()
    {
        return $this->belongsTo(\App\Models\Category::class);
    }

    public function views()
    {
        return $this->hasMany(\App\Models\TemaView::class);
    }
}
