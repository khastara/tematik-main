<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TemaView extends Model
{
    use HasFactory;
    protected $table = 'tema_views';
    protected $fillable = [
        'ip_address',
        'tema_id'
    ];
}
