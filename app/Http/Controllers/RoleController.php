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
use Illuminate\Support\Facades\Gate;
use Illuminate\Pagination\LengthAwarePaginator;

class RoleController extends Controller
{
    public function list (Request $request)
    {
        if (!Gate::allows('viewAny', \App\Models\Role::class)) {
            if ( $request->is('api/*')  ) {
                return response()->json([
                    'status' => false,
                    'message' => 'You are not authorized to view roles.'
                ], 422);
            } else {
                return redirect()->route('dashboard')->with('error', 'You are not authorized to view roles.');
            }
        }
        $search = $request->input('search');
        $perPage = $request->input('perPage') ?: 10;
        $orderby = $request->input('orderBy') ?: 'created_at';
        $order = $request->input('order') ?: 'DESC';

        $ori = \App\Models\Role::query()
            ->with(['permissions','users'])
            ->where('name','!=','superadmin')
            ->when($search, function ($query) use ($search) {
                $query->whereRaw('LOWER(label) LIKE ?', ["%{$search}%"]);
            })->orderBy($orderby,$order);
        $total = $ori->count();
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $roles = $ori->paginate($perPage)
            ->appends(['search' => $search, 'perPage' => $perPage]);

        if ( $request->is('api/*')  ) {
            $collections = $roles->getCollection()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'label' => $item->label,
                    'permissions' => $item->permissions,
                    'users' => count($item->users),
                    'created_at' => $item->created_at,
                    'updated_at' => $item->updated_at
                ];
            });
            return response()->json([
                'status' => true,
                'data' => $collections, 
                'currentPage' => $roles->currentPage(),
                'lastPage' => $roles->lastPage(),
                'total_data' => $total
            ], 200);
        } else {
            return Inertia::render('Role/List', compact('roles'));
        }
    }

    public function listPermissions (Request $request)
    {
        try {
            $collections = collect(\App\Models\Permission::orderBy('id','ASC')->get())->map(function ($item) {
                return [
                    'id' => $item->id,
                    'title' => $item->title
                ];
            });
            return response()->json([
                'data' => $collections,
                'status' => true
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function create ()
    {
        if (!Gate::allows('create', \App\Models\Role::class)) {
            // Redirect if not allowed
            return redirect()->route('dashboard')->with('error', 'You are not authorized to add role.');
        }
        $permissions = \App\Models\Permission::orderBy('id','ASC')->get();
        return Inertia::render('Role/Create', compact('permissions'));
    }

    public function add (Request $request)
    {
        if (!Gate::allows('create', \App\Models\Role::class)) {
            if ( $request->is('api/*')  ) {
                return response()->json([
                    'status' => false,
                    'message' => 'You are not authorized to create roles.'
                ], 422);
            } else {
                return redirect()->route('dashboard')->with('error', 'You are not authorized to add role.');
            }
        }
        $validate = Validator::make($request->all(), [
            'name' => 'required|string|min:5|max:255|unique:roles,label',
            'permissions' => 'required|Array|min:1'
        ],
        [
            'name.min' => 'Role minimal 5 karakter',
            'unique' => 'Role sudah digunakan',
            'required' => 'Silakan isi data terlebih dahulu',
        ]);

        if($validate->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'validation error form',
                'errors' => $validate->errors()->toArray()
            ], 422);
        }

        DB::beginTransaction();
            $role = \App\Models\Role::create([
                'name' => Str::slug($request->name,'_'),
                'label' => $request->name
            ]);
            $role->permissions()->sync($request->permissions ?? []);
        DB::commit();
        
        if ( $request->is('api/*')  ) {
            return response()->json([
                'status' => true,
                'message' => 'Role Created Successfully'
            ], 200);
        } else {
            return redirect(route('role.list', absolute: false));
        }
    }

    public function edit (\App\Models\Role $role)
    {
        if (!Gate::allows('update', \App\Models\Role::class)) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to update roles.'
            ], 422);
            // return redirect()->route('dashboard')->with('error', 'You are not authorized to update role.');
        }
        $permits = $role->permissions;
        return response()->json([
            'data' => [
                'role' => [
                    'id' => $role->id,
                    'name' => $role->label
                ],
                'permits' => $permits->select('id','title')
            ], 
            'status' => true
        ], 200);
    }

    public function update (Request $request, \App\Models\Role $role)
    {
        if (!Gate::allows('update', \App\Models\Role::class)) {
            if ( $request->is('api/*')  ) {
                return response()->json([
                    'status' => false,
                    'message' => 'You are not authorized to update roles.'
                ], 422);
            } else {
                return redirect()->route('dashboard')->with('error', 'You are not authorized to update role.');
            }
        }
        $validate = Validator::make($request->all(), [
            'name' => 'required|string|min:5|max:255|unique:roles,label,'.$role->id,
            'permissions' => 'required|Array|min:1'
        ],
        [
            'name.min' => 'Role minimal 5 karakter',
            'unique' => 'Role sudah digunakan',
            'required' => 'Silakan isi data terlebih dahulu',
        ]);

        if($validate->fails()) {
            throw ValidationException::withMessages($validate->errors()->toArray());
        }

        DB::beginTransaction();
            $role->name = Str::slug($request->name,'_');
            $role->label = $request->name;
            $role->permissions()->sync($request->permissions ?? []);
            $role->save();
        DB::commit();
        if ( $request->is('api/*')  ) {
            return response()->json([
                'status' => true,
                'message' => 'Role Updated Successfully'
            ], 200);
        } else {
            return redirect(route('role.list', absolute: false));
        }
    }

    public function delete (Request $request, \App\Models\Role $role)
    {
        if (!Gate::allows('delete', \App\Models\Role::class)) {
            if ( $request->is('api/*')  ) {
                return response()->json([
                    'status' => false,
                    'message' => 'You are not authorized to delete roles.'
                ], 422);
            } else {
                return redirect()->route('dashboard')->with('error', 'You are not authorized to delete role.');
            }
        }
        try {
            $role->users()->detach();
            $role->permissions()->detach();
            $role->forceDelete();
            if ( $request->is('api/*')  ) {
                return response()->json([
                    'status' => true,
                    'message' => 'Role Deleted Successfully'
                ], 200);
            } else {
                return redirect(route('role.list', absolute: false));
            }
        } catch (\Throwable $th) {
            if ( $request->is('api/*')  ) {
                return response()->json([
                    'status' => true,
                    'message' => $th->getMessage()
                ], 500);
            } else {
                return redirect(route('role.list', absolute: false));
            }
        }
    }
}
