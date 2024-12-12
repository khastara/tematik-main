<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Konten extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = [
        'title',
        'type',
        'description',
        'image',
        'editorial',
        'video',
        'file',
        'writer',
        'tema_id',
        'tema_description'
    ];

    protected $hidden = [
        'deleted_at'
    ];

    public function tema ()
    {
        return $this->belongsTo(\App\Models\Tema::class);
    }

    public function desc()
    {
        self::where('tema_id', $this->tema_id)
        ->where('tema_description', true)
        ->update(['tema_description' => false]);
        $this->update(['tema_description' => true]);
    }

    public function meta()
    {
        return $this->hasMany(\App\Models\KontenMeta::class);
    }

    public function getMeta($key, $default = null)
    {
        $meta = $this->meta()->where('meta_key', $key)->first();
        return $meta ? $meta->meta_value : $default;
    }

    public function setMeta($key, $value)
    {
        $this->meta()->updateOrCreate(
            ['meta_key' => $key],
            ['meta_value' => $value]
        );
    }

    public function deleteMeta($key)
    {
        return $this->meta()->where('meta_key', $key)->delete();
    }

    public function deleteMissingMeta(array $newKeys)
    {
        $existingKeys = $this->meta()->pluck('meta_key')->toArray();
        $keysToDelete = array_diff($existingKeys, $newKeys);
        $this->meta()->whereIn('meta_key', $keysToDelete)->delete();
    }
}
