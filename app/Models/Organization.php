<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Organization extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = [
        'title',
        'description',
        'image'
    ];

    protected $hidden = [
        'deleted_at'
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'organization_user')
                    ->withPivot('role');
    }

    public function usersWithModulePermission($module)
    {
        return $this->users->filter(function ($user) use ($module) {
            return $user->hasModule($module);
        });
    }

    public function scopeSearchByTitle($query, $searchTerm)
    {
        $searchTerm = strtolower($searchTerm);
        return $query->select('organizations.*')
            ->where('name', 'ILIKE', '%' . $searchTerm . '%');
    }

    public function tema()
    {
        return $this->belongsToMany(Tema::class, 'tema_organization', 'organization_id', 'tema_id');
    }
}
