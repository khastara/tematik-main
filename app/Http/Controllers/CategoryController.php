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
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;

class CategoryController extends Controller
{
    public function list (Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('perPage') ?: 10;
        $orderby = $request->input('orderBy') ?: 'created_at';
        $order = $request->input('order') ?: 'DESC';

        try {
            $ori = \App\Models\Category::query()
                ->when($search, function ($query) use ($search) {
                    $query->whereRaw('LOWER(title) LIKE ?', ["%{$search}%"]);
                })->orderBy($orderby,$order);
            $total = $ori->count();
            $cats = $ori->paginate($perPage)
                ->appends(['search' => $search, 'perPage' => $perPage]);
                
            $collections = $cats->getCollection()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'slug' => $item->slug,
                    'desc' => $item->description,
                    'image' => $item->image
                ];
            });
            return response()->json([
                'status' => true,
                'data' => $collections, 
                'currentPage' => $cats->currentPage(),
                'lastPage' => $cats->lastPage(),
                'total_data' => $total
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
        if (!Gate::allows('create', \App\Models\User::class)) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to create category.'
            ], 422);
        }
        $validate = Validator::make($request->all(), [
            'title' => 'required|unique:categories',
            'desc' => 'required',
            'slug' => 'required|alpha_dash|max:10|lowercase|unique:'.\App\Models\Category::class,
            'logo' => 'file|mimes:jpg,png',
        ],
        [
            'required' => 'Silakan isi data terlebih dahulu',
            'alpha_dash' => 'Gunakan - atau _ untuk mengganti space',
            'title.unique' => 'Nama Kategori sudah digunakan',
            'slug.unique' => 'Slug Kategori sudah digunakan',
            'max' => 'Maximum :max karakter',
            'lowercase' => 'Hanya gunakan huruf kecil',
            'mimes' => 'Hanya boleh file format JPG/PNG',
        ]);

        if($validate->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'validation error form',
                'errors' => $validate->errors()
            ], 422);
        }
        try {
            $filename = null;
            if ($request->hasFile('logo')){
                $name = now()->timestamp.".{$request->logo->getClientOriginalName()}";
                $filename = $request->logo->storeAs('images/category/image', $name, 'public');
            }
            DB::beginTransaction();
                \App\Models\Category::create([
                    'title' => $request->title,
                    'slug' => Str::slug($request->slug,'_'),
                    'description' => $request->desc,
                    'image' => $filename ?? null
                ]); 
            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Category Created Successfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        if (!Gate::allows('update', \App\Models\User::class)) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to update category.'
            ], 422);
        }
        $validate = Validator::make($request->all(), [
            'title' => 'required|unique:categories,title,'.$id,
            'desc' => 'required',
            'slug' => [
                'required',
                'alpha_dash',
                'lowercase',
                'max:10',
                Rule::unique('categories')->ignore($id),
            ],
            'image' => 'file|mimes:jpg,png',
        ],
        [
            'required' => 'Silakan isi data terlebih dahulu',
            'slug.unique' => 'Slug sudah digunakan',
            'title.unique' => 'Nama Kategori sudah digunakan',
            'max' => 'Maximum :max karakter',
            'alpha_dash' => 'Gunakan - atau _ untuk mengganti space',
            'lowercase' => 'Hanya gunakan huruf kecil',
            'mimes' => 'Hanya boleh file format JPG/PNG',
        ]);

        if($validate->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'validation error form',
                'errors' => $validate->errors()
            ], 422);
        }
        
        try {
            $cat = \App\Models\Category::findOrFail($id);
            $filename = null;
            if ($request->hasFile('logo')){
                $name = now()->timestamp.".{$request->logo->getClientOriginalName()}";
                $filename = $request->logo->storeAs('images/category/image', $name, 'public');
            }
            $cat->update([
                'title' => $request->title,
                'slug' => $request->slug,
                'description' => $request->desc,
                'image' => $filename ?? $cat->image
            ]);
            
            return response()->json([
                'status' => true,
                'message' => 'Category Updated Successfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => true,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function delete (Request $request, $id)
    {
        if (!Gate::allows('delete', \App\Models\User::class)) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to delete category.'
            ], 422);
        }
        try {
            $cat = \App\Models\Category::findOrFail($id);
            if ($cat->tema()->count()) {
                return response()->json([
                    'status' => true,
                    'message' => 'Kategori sedang digunakan'
                ], 412);
            } else {
                DB::beginTransaction();
                    $cat->forceDelete();
                DB::commit();
            }
            return response()->json([
                'status' => true,
                'message' => 'Category Deleted Successfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => true,
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
