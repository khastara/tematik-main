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
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;

class OrganizationController extends Controller
{
    public function list (Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('perPage') ?: 10;
        $orderby = $request->input('orderBy') ?: 'created_at';
        $order = $request->input('order') ?: 'DESC';

        $ori = \App\Models\Organization::query()
            ->when($search, function ($query) use ($search) {
                $query->whereRaw('LOWER(title) LIKE ?', ["%{$search}%"]);
            })->orderBy($orderby,$order);
        $total = $ori->count();
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $orgs = $ori->paginate($perPage)
            ->appends(['search' => $search, 'perPage' => $perPage]);
        if ( $request->is('api/*')  ) {
            $collections = $orgs->getCollection()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'users' => $item->users->select('id','name','email'),
                    'created_at' => $item->created_at,
                    'updated_at' => $item->updated_at
                ];
            });
            return response()->json([
                'status' => true,
                'roles' => \App\Models\Role::where('name','!=','superadmin')->select('id','label')->get()->toArray(),
                'data' => $collections, 
                'currentPage' => $orgs->currentPage(),
                'lastPage' => $orgs->lastPage(),
                'total_data' => $total
            ], 200);
        } else {
            return Inertia::render('Organization/List', compact('orgPage'));
        }
    }

    public function edit (\App\Models\Organization $org)
    {
        try {
            return response()->json( [
                'data' => [
                    'id' => $org->id,
                    'title' => $org->title,
                    'desc' => $org->description,
                    'image' => $org->image
                ], 
                'status' => true
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function add (Request $request)
    {
        if (!Gate::allows('create', \App\Models\Organization::class)) {
            if ( $request->is('api/*')  ) {
                return response()->json([
                    'status' => false,
                    'message' => 'You are not authorized to create organizations.'
                ], 422);
            } else {
                return redirect()->route('dashboard')->with('error', 'You are not authorized to create organizations.');
            }
        }
        $validate = Validator::make($request->all(), [
            'title' => 'required|string|unique:organizations,title',
            'desc' => 'required',
            'logo' => 'file|mimes:jpg,png',
        ],
        [
            'required' => 'Silakan isi data terlebih dahulu',
            'unique' => 'Data ini sudah digunakan',
            'mimes' => 'Hanya boleh file format JPG/PNG',
        ]);

        if($validate->fails()) {
            if ( $request->is('api/*')  ) {
                return response()->json([
                    'status' => false,
                    'message' => 'validation error form',
                    'errors' => $validate->errors()
                ], 422);
            } else {
                throw ValidationException::withMessages($validate->errors()->toArray());
            }
        }
        
        $filename = null;
        if ($request->hasFile('logo')){
            $name = now()->timestamp.".{$request->logo->getClientOriginalName()}";
            $filename = $request->logo->storeAs('images/organization/image', $name, 'public');
        }
        DB::beginTransaction();
            \App\Models\Organization::create([
                'title' => $request->title,
                'description' => $request->desc,
                'image' => $filename ?? null
            ]); 
        DB::commit();

        if ( $request->is('api/*')  ) {
            return response()->json([
                'status' => true,
                'message' => 'Organization Created Successfully'
            ], 200);
        } else {
            return redirect(route('organization.list', absolute: false));
        }
    }

    public function update(Request $request, $id)
    {
        if (!Gate::allows('update', \App\Models\User::class)) {
            if ( $request->is('api/*')  ) {
                return response()->json([
                    'status' => false,
                    'message' => 'You are not authorized to update organizations.'
                ], 422);
            } else {
                return redirect()->route('dashboard')->with('error', 'You are not authorized to update organizations.');
            }
        }
        $validate = Validator::make($request->all(), [
            'title' => 'required|string|unique:organizations,title,'.$id,
            'desc' => 'required',
            'image' => 'file|mimes:jpg,png',
        ],
        [
            'required' => 'Silakan isi data terlebih dahulu',
            'unique' => 'Data ini sudah digunakan',
            'mimes' => 'Hanya boleh file format JPG/PNG',
        ]);

        if($validate->fails()) {
            if ( $request->is('api/*')  ) {
                return response()->json([
                    'status' => false,
                    'message' => 'validation error form',
                    'errors' => $validate->errors()
                ], 422);
            } else {
                throw ValidationException::withMessages($validate->errors()->toArray());
            }
        }
        
        try {
            $org = \App\Models\Organization::findOrFail($id);
            $filename = null;
            if ($request->hasFile('logo')){
                $name = now()->timestamp.".{$request->logo->getClientOriginalName()}";
                $filename = $request->logo->storeAs('images/organization/image', $name, 'public');
            }
            $org->update([
                'title' => $request->title,
                'description' => $request->desc,
                'image' => $filename ?? $org->logo
            ]);
            if ($request->users) $org->users()->sync($request->users);
            
            if ( $request->is('api/*')  ) {
                return response()->json([
                    'status' => true,
                    'message' => 'Organization Updated Successfully'
                ], 200);
            } else {
                return redirect(route('organization.list', absolute: false));
            }
        } catch (\Throwable $th) {
            if ( $request->is('api/*')  ) {
                return response()->json([
                    'status' => true,
                    'message' => $th->getMessage()
                ], 500);
            } else {
                return redirect()->back();
            }
        }
    }

    public function delete (Request $request, $id)
    {
        if (!Gate::allows('delete', \App\Models\User::class)) {
            if ( $request->is('api/*')  ) {
                return response()->json([
                    'status' => false,
                    'message' => 'You are not authorized to delete organizations.'
                ], 422);
            } else {
                return redirect()->route('dashboard')->with('error', 'You are not authorized to delete organizations.');
            }
        }
        try {
            $org = \App\Models\Organization::findOrFail($id);
            if ($org->tema()->count()) {
                return response()->json([
                    'status' => true,
                    'message' => 'Organisasi sedang terikat dengan tema'
                ], 412);
            } else {
                DB::beginTransaction();
                    $org->forceDelete();
                DB::commit();
            }
            if ( $request->is('api/*')  ) {
                return response()->json([
                    'status' => true,
                    'message' => 'Organization Deleted Successfully'
                ], 200);
            } else {
                return redirect(route('organization.list', absolute: false));
            }
        } catch (\Throwable $th) {
            if ( $request->is('api/*')  ) {
                return response()->json([
                    'status' => true,
                    'message' => $th->getMessage()
                ], 500);
            } else {
                return redirect(route('organization.list', absolute: false));
            }
        }
    }

    public function listUser (Request $request, \App\Models\Organization $org)
    {
        if (!Gate::allows('viewAny', \App\Models\User::class)) {
            if ( $request->is('api/*')  ) {
                return response()->json([
                    'status' => false,
                    'message' => 'You are not authorized to view user organizations.'
                ], 422);
            } else {
                return redirect()->back()->with('error', 'You are not authorized to view user organizations.');
            }
        }
        $userSearch = $request->input('search');
        $perPage = $request->input('perPage') ?: 10;
        $orderby = $request->input('orderBy') ?: 'created_at';
        $order = $request->input('order') ?: 'DESC';

        $data = $org->users()
            ->where(function ($query) use ($userSearch) {
            $query->whereRaw('LOWER(name) like ?', ['%' . $userSearch . '%'])
                  ->orWhereRaw('LOWER(email) like ?', ['%' . $userSearch . '%']);
        })->orderBy($orderby,$order);
        $total = $data->count();
        $users = $data->with('roles')->paginate($perPage);
        $title = $org->title;
        
        if ( $request->is('api/*')  ) {
            $collections = $users->getCollection()->map(function ($item){
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'email' => $item->email,
                    'role' => $item->roles->first()->label
                ];
            });
            return response()->json([
                'status' => true,
                'data' => $collections, 
                'currentPage' => $users->currentPage(),
                'lastPage' => $users->lastPage(),
                'total_data' => $total
            ], 200);
        } else {
            return Inertia::render('Organization/ListUser', compact('org','users','title','total'));
        }
    }

    public function addUser (Request $request, \App\Models\Organization $org)
    {
        if (!Gate::allows('create', \App\Models\User::class)) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to add/edit user organizations.'
            ], 422);    
        }
        $user = \App\Models\User::where('id',intval($request->update))->first();
        try {
            return response()->json([
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'role' => $user->roles->first()->id
                ], 
                'status' => true
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function postUser (Request $request, \App\Models\Organization $org)
    {
        if (!Gate::allows('update', \App\Models\User::class) || 
        !Gate::allows('create', \App\Models\User::class)) {
            if ( $request->is('api/*')  ) {
                return response()->json([
                    'status' => false,
                    'message' => 'You are not authorized to add/edit user organizations.'
                ], 422);
            } else {
                return redirect()->back()->with('error', 'You are not authorized to update user organizations.');
            }
        }
        if ($request->update) {
            $rule = [
                'name' => 'required|string|min:5|max:255',
                'role' => 'required'
            ];
        } else {
           $rule = [
                'name' => 'required|string|min:5|max:255',
                'email' => 'required|string|lowercase|email:strict|max:255|unique:'.\App\Models\User::class,
                'role' => 'required'
           ];
        }
        $validate = Validator::make($request->all(), $rule ,
        [
            'name.min' => 'Nama minimal 5 karakter',
            'email.email' => 'Format Email yang anda input salah',
            'email.unique' => 'Email sudah pernah digunakan',
            'required' => 'Silakan isi data terlebih dahulu',
            'required_if' => 'Silakan isi data terlebih dahulu'
        ]);

        if($validate->fails()) {
            if ( $request->is('api/*')  ) {
                return response()->json([
                    'status' => false,
                    'message' => 'validation error form',
                    'errors' => $validate->errors()
                ], 422);
            } else {
                throw ValidationException::withMessages($validate->errors()->toArray());
            }
        }

        DB::beginTransaction();
            if ($request->update) {
                $user = \App\Models\User::find($request->update);
                $user->update([
                    'name' => $request->name
                ]);
            } else {
                $password = Str::password(10);
                $user = \App\Models\User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($password)
                ]);
                \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\RegisterUserMail([
                    'title' => $org->title,
                    'password' => $password
                ]));
            }
            $user->roles()->sync($request->role);
            $user->organizations()->sync([$org->id => ['role' => 'user']]);
        DB::commit();
        if ( $request->is('api/*')  ) {
            return response()->json([
                'status' => true,
                'message' => $request->update ? 'User Updated Successfully' : 'User Created Successfully'
            ], 200);
        } else {
            return redirect(route('organization.list.user',['org' => $org->id]));
        }
    }
}
