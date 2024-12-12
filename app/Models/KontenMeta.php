<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KontenMeta extends Model
{
    use HasFactory;
    protected $fillable = [
        'konten_id',
        'meta_key',
        'meta_value'
    ];

    public function konten()
    {
        return $this->belongsTo(\App\Models\Konten::class);
    }
}
