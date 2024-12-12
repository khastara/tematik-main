<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;

class PageController extends Controller
{
    public function list (Request $request)
    {
        if (!Gate::allows('viewAny', \App\Models\User::class, \App\Models\User::class)) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to view page.'
            ], 422);
        }

        $perPage = $request->input('perPage', 10);
        try {
            $ori = \App\Models\Page::query()->where('slug','tentang-kami');
            $total = $ori->count();
            $page = $ori->paginate($perPage)
                ->appends(['perPage' => $perPage]);
                
            $collections = $page->getCollection();
            return response()->json([
                'status' => true,
                'data' => $collections, 
                'currentPage' => $page->currentPage(),
                'lastPage' => $page->lastPage(),
                'total_data' => $total
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => true,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function create (Request $request)
    {
        if (!Gate::allows('create', \App\Models\User::class,\App\Models\User::class)) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to create page.'
            ], 422);
        }
        
        $validate = Validator::make($request->all(), [
            'title' => 'required',
            'slug' => 'required|alpha_dash|lowercase|unique:'.\App\Models\Page::class,
            'image' => 'nullable|file|mimes:jpg,png'
        ],
        [
            'required' => 'Silakan isi data terlebih dahulu',
            'required_if' => 'Silakan isi data terlebih dahulu',
            'min' => 'Hanya boleh min :min karakter',
            'max' => 'Hanya boleh max :max karakter',
            'file' => 'Harus dalam bentuk file',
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
            if ($request->hasFile('image')){
                $name = now()->timestamp.".{$request->image->getClientOriginalName()}";
                $filename = $request->image->storeAs('assets/tema/konten/image', $name, 'public');
            }
            DB::beginTransaction();
                \App\Models\Page::create([
                    'title' => $request->title,
                    'slug' => $request->slug,
                    'description' => $request->desc ?? null,
                    'image' => $filename,
                    'content' => $request->content ?? null,
                ]); 
            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Page Created Successfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => true,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function update (Request $request, \App\Models\Page $id)
    {
        if (!Gate::allows('update', \App\Models\User::class,\App\Models\User::class)) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to update page.'
            ], 422);
        }
        
        $validate = Validator::make($request->all(), [
            'title' => 'required',
            // 'image' => 'nullable|file|mimes:jpg,png'
        ],
        [
            'required' => 'Silakan isi data terlebih dahulu',
            'required_if' => 'Silakan isi data terlebih dahulu',
            'min' => 'Hanya boleh min :min karakter',
            'max' => 'Hanya boleh max :max karakter',
            'file' => 'Harus dalam bentuk file',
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
            if ($request->hasFile('image')){
                $name = now()->timestamp.".{$request->image->getClientOriginalName()}";
                $filename = $request->image->storeAs('assets/tema/konten/image', $name, 'public');
            }
            DB::beginTransaction();
                $id->update([
                    'title' => $request->title,
                    'description' => $request->desc ?? $id->description,
                    'image' => $filename ?? $id->image,
                    'content' => $request->content ?? $id->content,
                ]); 
            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Page updated Successfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => true,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function delete ($id)
    {
        try {
            DB::beginTransaction();
                $page = \App\Models\Page::findOrFail($id);
                $page->delete();
            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Page Deleted Successfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => true,
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
