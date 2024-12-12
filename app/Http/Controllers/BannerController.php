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

class BannerController extends Controller
{
    public function list (Request $request)
    {
        if (!Gate::allows('viewAny', \App\Models\User::class)) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to view banner.'
            ], 422);
        }

        $search = $request->input('search');
        $perPage = $request->input('perPage', 10);

        $ori = \App\Models\Banner::query()
            ->when($search, function ($query) use ($search) {
                $query->whereRaw('LOWER(title) LIKE ?', ["%{$search}%"]);
            });
        $total = $ori->count();
        $banner = $ori->paginate($perPage)
            ->appends(['search' => $search, 'perPage' => $perPage]);
            
        $collections = $banner->getCollection()->map(function ($item) {
            return [
                'id' => $item->id,
                'title' => $item->title,
                'image' => $item->image,
                'link' => $item->link
            ];
        });
        return response()->json([
            'data' => $collections, 
            'currentPage' => $banner->currentPage(),
            'lastPage' => $banner->lastPage(),
            'total_data' => $total
        ], 200);
    }
    
    public function add (Request $request)
    {
        if (!Gate::allows('create', \App\Models\User::class)) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to create banner.'
            ], 422);
        }
        
        $validate = Validator::make($request->all(), [
            'title' => 'required',
            'image' => 'required|file|mimes:jpg,png',
        ],
        [
            'required' => 'Silakan isi data terlebih dahulu',
            'mimes' => 'Hanya boleh file format JPG/PNG',
        ]);

        if($validate->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'validation error form',
                'errors' => $validate->errors()
            ], 422);
        }
        
        $filename = null;
        if ($request->hasFile('image')){
            $name = now()->timestamp.".{$request->image->getClientOriginalName()}";
            $filename = $request->image->storeAs('images/banner/image', $name, 'public');
        }
        DB::beginTransaction();
            \App\Models\Banner::create([
                'title' => $request->title,
                'link' => $request->link ?? null,
                'image' => $filename
            ]); 
        DB::commit();

        return response()->json([
            'status' => true,
            'message' => 'Banner Created Successfully'
        ], 200);
    }

    public function update(Request $request, $id)
    {
        if (!Gate::allows('update', \App\Models\User::class)) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to update banner.'
            ], 422);
        }
        $validate = Validator::make($request->all(), [
            'title' => 'required',
            'image' => 'file|mimes:jpg,png',
        ],
        [
            'required' => 'Silakan isi data terlebih dahulu',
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
            $banner = \App\Models\Banner::findOrFail($id);
            $filename = null;
            if ($request->hasFile('image')){
                $name = now()->timestamp.".{$request->image->getClientOriginalName()}";
                $filename = $request->image->storeAs('images/banner/image', $name, 'public');
            }
            $banner->update([
                'title' => $request->title,
                'link' => $request->link ?? $banner->link,
                'image' => $filename ?? $banner->image
            ]);
            
            return response()->json([
                'status' => true,
                'message' => 'Banner Updated Successfully'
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
                'message' => 'You are not authorized to delete banner.'
            ], 422);
        }
        try {
            $banner = \App\Models\Banner::findOrFail($id);
            $banner->delete();
            return response()->json([
                'status' => true,
                'message' => 'Banner Deleted Successfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => true,
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
