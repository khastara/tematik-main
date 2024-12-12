<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = \App\Models\User::where('email','super@admin.tematik')->first();
        if (!$user) {
            $user = \App\Models\User::create([
                'name' => 'Super Admin',
                'email' => 'super@admin.tematik',
                'password' => Hash::make('password')
            ]);

            $roles = [
                [
                    'id' => 1,
                    'name' => 'superadmin',
                    'label' => 'Superadmin'
                ]
            ];
            \App\Models\Role::insert($roles);
            \App\Models\User::findOrFail($user->id)->roles()->sync(1);
        }

        $perm = ['list','create','edit','delete'];
        $models = ['user','role','organization','category','banner','tema','konten'];
        $combine = [];
        for($i = 0; $i < count($models);$i++) {
            for($j = 0; $j < count($perm);$j++) {
                array_push($combine,['title' => $perm[$j].'_'.$models[$i]]);
            }
        }
        $permissions = [
            [
                'title' => 'view_dashboard',
            ],
            // ------------------------
            [
                'title' => 'list_setting',
            ],
            [
                'title' => 'edit_setting',
            ],
            // ------------------------
            ...$combine
        ];
        // \App\Models\Permission::insert($permissions);
        $ids = [];
        foreach ($permissions as $e) {
            $data = \App\Models\Permission::where('title',$e['title'])->first();
            if (!$data) {
                $data = \App\Models\Permission::create($e);
            }
            array_push($ids, $data->id);
        }
        \App\Models\Role::findOrFail(1)->permissions()->sync($ids);
    }
}
