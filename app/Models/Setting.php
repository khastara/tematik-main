<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Setting extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected ?string $teamForeignKey = null;
    protected $guarded = ['id'];
    protected $fillable = ['key', 'value'];

    public static function getValue(string $key, $default = null)
    {
        $value = static::query()
            ->where('key', $key)
            ->value('value');

        return $value ?? $default;
    }

    public static function has($key): bool
    {
        return static::query()
            ->where('key', $key)
            ->exists();
    }

    public static function removeSetting($key): void
    {
        static::query()
            ->where('key', $key)
            ->delete();
    }

    public static function set(string $key, $value = null)
    {
        $data = ['key' => $key];
        return static::updateOrCreate($data, compact('value'));
    }

    protected static function normalizeKeys($keys): string|Collection|bool
    {
        if (is_bool($keys)) {
            return $keys;
        }

        if (is_string($keys)) {
            return $keys;
        }

        return collect($keys)->flatten()->filter();
    }
}
