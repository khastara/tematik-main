<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function list (Request $request)
    {
        $users = \App\Models\User::whereNotIn('id', [Auth::user()->id])->with('roles','organizations')->orderBy('id','DESC')->get();
        return Inertia::render('User/List', compact('users'));
    }

    public function create ()
    {
        $roles = \App\Models\Role::whereNotIn('name',['superadmin'])->get();
        $orgs = \App\Models\Organization::get();
        return Inertia::render('User/Create', compact('roles','orgs'));
    }

    public function add (Request $request)
    {
        $validate = Validator::make($request->all(), [
            'name' => 'required|string|min:5|max:255',
            'email' => 'required|string|lowercase|email:strict|max:255|unique:'.\App\Models\User::class,
            'role' => 'required',
            // 'org' => 'required'
        ],
        [
            'name.min' => 'Nama minimal 5 karakter',
            'email.email' => 'Email yang anda input salah',
            'email.unique' => 'Email sudah digunakan',
            'required' => 'Silakan isi data terlebih dahulu'
        ]);

        if($validate->fails()) {
            throw ValidationException::withMessages($validate->errors()->toArray());
        }

        DB::beginTransaction();
            $user = \App\Models\User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make(Str::password(10))
            ]);
            $user->roles()->sync($request->role);
            // $user->organization()->sync($request->org);
        DB::commit();

        return redirect(route('user.list', absolute: false));
    }
    
    public function delete ($id)
    {
        try {
            $user = \App\Models\User::findOrFail($id);
            DB::beginTransaction();
                $user->roles()->sync([]);
                $user->forceDelete();
            DB::commit();
            
            return response()->json([
                'message' => 'User Deleted',
                'status' => true
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function edit (\App\Models\User $user)
    {
        $orgs = \App\Models\Organization::get();
        $orgr = $user->organizations->first();
        
        return Inertia::render('User/Edit', compact('user','orgs','orgr'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $validate = Validator::make($request->all(), [
            'name' => 'required|string|min:5|max:255',
            'org' => 'required'
        ],
        [
            'name.min' => 'nama minimal 5 karakter'
        ]);

        if($validate->fails()) {
            throw ValidationException::withMessages($validate->errors()->toArray());
        }
        
        try {
            $user = \App\Models\User::findOrFail($id);
            $user->update([
                'name' => $request->name
            ]);
            $user->organization()->sync($request->org);

            return redirect(route('user.list', absolute: false));
        } catch (\Throwable $th) {
            Log::channel('single')->info($th->getMessage());
            return redirect()->back();
        }
    }

    public function listSubscribe (Request $request)
    {
        $users = \App\Models\Subscriber::orderBy('id','DESC')->get();
        return Inertia::render('User/ListSubscribe', compact('users'));
    }
}
