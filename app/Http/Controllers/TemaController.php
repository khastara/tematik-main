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
use Illuminate\Validation\Rule;

class TemaController extends Controller
{
    public function list (Request $request)
    {
        if (!Gate::allows('viewAny', \App\Models\Tema::class, \App\Models\User::class)) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to list Tema.'
            ], 422);
        }

        $search = $request->input('search');
        $perPage = $request->input('perPage') ?: 10;
        $orderby = $request->input('orderBy') ?: 'created_at';
        $order = $request->input('order') ?: 'DESC';
        try {
            $ori = \App\Models\Tema::query()
                ->when($search, function ($query) use ($search) {
                    $query->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"]);
                })->orderBy($orderby,$order);
            if ($request->user()->role()->id > 1) {
                $temaid = $request->user()->temas()->pluck('id')->toArray();
                $ori->whereIn('id',$temaid);
            }
            $total = $ori->count();
            $tema = $ori->paginate($perPage)
                ->appends(['search' => $search, 'perPage' => $perPage]);
                
            $collections = $tema->getCollection();
            return response()->json([
                'status' => true,
                'data' => $collections, 
                'currentPage' => $tema->currentPage(),
                'lastPage' => $tema->lastPage(),
                'total_data' => $total
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => true,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function add (Request $request)
    {
        if (!Gate::allows('create', \App\Models\Tema::class, \App\Models\User::class)) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to create tema.'
            ], 422);
        }
        
        $validate = Validator::make($request->all(), [
            'name' => 'required',
            'path' => 'required|string|unique:tema,path|regex:/^[a-z0-9]+(-[a-z0-9]+)*$/',
            'category' => 'required',
            'pattern_1' => 'file|mimes:jpg,png',
            'pattern_2' => 'file|mimes:jpg,png',
            'color_1' => 'required|min:7|max:7',
            'color_2' => 'nullable|min:7|max:7',
            'address' => 'nullable|string|min:1',
            'email' => 'nullable|email:strict',
            'image' => 'required|file|mimes:jpg,png',
            'banner' => 'nullable|file|mimes:jpg,png',
        ],
        [
            'required' => 'Silakan isi data terlebih dahulu',
            'min' => 'Hanya boleh min :min karakter',
            'max' => 'Hanya boleh max :max karakter',
            'file' => 'Harus dalam bentuk file',
            'path.regex' => 'Tidak boleh karakter khusus, tidak boleh undescore, tanpa spasi, bisa menggunakan (-)',
            'path.unique' => 'Path ini sudah pernah digunakan',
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
            $filename = ['','','',''];
            if ($request->hasFile('pattern_1')){
                $name = now()->timestamp.".{$request->pattern_1->getClientOriginalName()}";
                $filename[0] = $request->pattern_1->storeAs('images/tema/image', $name, 'public');
            }
            if ($request->hasFile('pattern_2')){
                $name = now()->timestamp.".{$request->pattern_2->getClientOriginalName()}";
                $filename[1] = $request->pattern_2->storeAs('images/tema/image', $name, 'public');
            }
            if ($request->hasFile('image')){
                $name = now()->timestamp.".{$request->image->getClientOriginalName()}";
                $filename[2] = $request->image->storeAs('images/tema/image', $name, 'public');
            }
            if ($request->hasFile('banner')){
                $name = now()->timestamp.".{$request->banner->getClientOriginalName()}";
                $filename[3] = $request->banner->storeAs('images/tema/image', $name, 'public');
            }
            DB::beginTransaction();
                $tema = \App\Models\Tema::create([
                    'name' => $request->name,
                    'path' => $request->path,
                    'address' => $request->address,
                    'sub_info' => $request->sub ?? null,
                    'add_info' => $request->info,
                    'tokoh' => $request->tokoh,
                    'description' => $request->desc ?? null,
                    'category_id' => $request->category,
                    'color_1' => $request->color_1,
                    'color_2' => $request->color_2 ?? null,
                    'pattern_1' => !empty($filename[0]) ? $filename[0] : null,
                    'pattern_2' => !empty($filename[1]) ? $filename[1] : null,
                    'image' => !empty($filename[2]) ? $filename[2] : null,
                    'bg_banner' => !empty($filename[3]) ? $filename[3] : null,
                    'web_title' => $request->web_title ?? null,
                    'email' => $request->email ?? null,
                    'twitter' => $request->twitter ?? null,
                    'ig' => $request->ig ?? null,
                    'fb' => $request->fb ?? null,
                    'youtube' => $request->youtube ?? null
                ]); 
            DB::commit();
            
            if (Auth::user()->organizations()->first()) {
                $tema->organizations()->sync(Auth::user()->organizations()->first()->id);
            }

            return response()->json([
                'status' => true,
                'message' => 'Tema Created Successfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => true,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        if (!Gate::allows('update', \App\Models\Tema::class, \App\Models\User::class)) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to update tema.'
            ], 422);
        }
        $validate = Validator::make($request->all(), [
            'name' => 'required',
            'path' => [
                'required',
                'string',
                'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/',
                Rule::unique('tema')->ignore($id)
            ],
            'category' => 'required',
            'pattern_1' => 'file|mimes:jpg,png',
            'pattern_2' => 'file|mimes:jpg,png',
            'color_1' => 'required|min:7|max:7',
            'color_2' => 'nullable|min:7|max:7',
            'address' => 'nullable|string|min:1',
            'email' => 'nullable|email:strict',
            'image' => 'nullable|file|mimes:jpg,png',
            'banner' => 'nullable|file|mimes:jpg,png',
        ],
        [
            'required' => 'Silakan isi data terlebih dahulu',
            'min' => 'Hanya boleh min :min karakter',
            'max' => 'Hanya boleh max :max karakter',
            'file' => 'Harus dalam bentuk file',
            'path.regex' => 'Tidak boleh karakter khusus, tidak boleh undescore, tanpa spasi, bisa menggunakan (-)',
            'path.unique' => 'Path ini sudah pernah digunakan',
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
            $tema = \App\Models\Tema::findOrFail($id);
            $filename = ['','','',''];
            if ($request->hasFile('pattern_1')){
                $name = now()->timestamp.".{$request->pattern_1->getClientOriginalName()}";
                $filename[0] = $request->pattern_1->storeAs('images/tema/image', $name, 'public');
            }
            if ($request->hasFile('pattern_2')){
                $name = now()->timestamp.".{$request->pattern_2->getClientOriginalName()}";
                $filename[1] = $request->pattern_2->storeAs('images/tema/image', $name, 'public');
            }
            if ($request->hasFile('image')){
                $name = now()->timestamp.".{$request->image->getClientOriginalName()}";
                $filename[2] = $request->image->storeAs('images/tema/image', $name, 'public');
            }
            if ($request->hasFile('banner')){
                $name = now()->timestamp.".{$request->banner->getClientOriginalName()}";
                $filename[3] = $request->banner->storeAs('images/tema/image', $name, 'public');
            }
            $tema->update([
                'name' => $request->name,
                'path' => $request->path,
                'address' => $request->address,
                'sub_info' => $request->sub,
                'add_info' => $request->info,
                'tokoh' => $request->tokoh,
                'category_id' => $request->category,
                'description' => $request->desc,
                'color_1' => $request->color_1,
                'color_2' => $request->color_2,
                'active' => $request->active ?? $tema->active,
                'pattern_1' => !empty($filename[0]) ? $filename[0] : $tema->pattern_1,
                'pattern_2' => !empty($filename[1]) ? $filename[1] : $tema->pattern_2,
                'image' => !empty($filename[2]) ? $filename[2] : $tema->image,
                'bg_banner' => !empty($filename[3]) ? $filename[3] : $tema->bg_banner,
                'web_title' => $request->web_title,
                'email' => $request->email,
                'twitter' => $request->twitter,
                'ig' => $request->ig,
                'fb' => $request->fb,
                'youtube' => $request->youtube
            ]);
            
            return response()->json([
                'status' => true,
                'message' => 'Tema Updated Successfully'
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
        if (!Gate::allows('delete', \App\Models\Tema::class, \App\Models\User::class)) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to delete tema.'
            ], 422);
        }
        try {
            $tema = \App\Models\Tema::findOrFail($id);
            $tema->forceDelete();
            return response()->json([
                'status' => true,
                'message' => 'Tema Deleted Successfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => true,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function assignOrg (Request $request, $id)
    {
        if (!Gate::allows('update', \App\Models\Tema::class, \App\Models\User::class)) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to connect tema.'
            ], 422);
        }
        
        $validate = Validator::make($request->all(), [
            'org' => 'required|exists:organizations,id'
        ],
        [
            'required' => 'Silakan isi data terlebih dahulu',
            'min' => 'Hanya boleh min :min karakter',
            'max' => 'Hanya boleh max :max karakter',
            'exist' => 'Organisasi tidak ditemukan',
            'Array' => 'Harus dalam bentuk array',
        ]);

        if($validate->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'validation error form',
                'errors' => $validate->errors()
            ], 422);
        }
        try {
            
        DB::beginTransaction();
            $tema = \App\Models\Tema::findOrFail($id);
            $tema->organizations()->sync($request->org);
            foreach ($tema->organizations()->first()->usersWithModulePermission('create_tema') as $userId) { 
                \Illuminate\Support\Facades\Mail::to($userId->email)->send(new \App\Mail\TemaInvitationMail([
                    'tema' => $tema->name
                ]));
            }
        DB::commit();
            
            return response()->json([
                'status' => true,
                'message' => 'Berhasil mengundang org user Tema'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => true,
                'message' => $th->getMessage()
            ], 500);
        }
        
    }

    public function getOrg (Request $request, $id)
    {
        if (!Gate::allows('update', \App\Models\Tema::class, \App\Models\User::class)) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to connect tema.'
            ], 422);
        }

        try {
            $tema = \App\Models\Tema::findOrFail($id);
            $org = $tema->organizations();
            return response()->json([
                'status' => true,
                'data' => [
                    'org' => $org->select('organizations.id')->first()
                ],
                'message' => 'Berhasil mengambil Org Tema'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => true,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function trackView(Request $request, \App\Models\Tema $tema)
    {
        $ipAddress = $request->ip();
        $recentView = $tema->views()
            ->where('ip_address', $ipAddress)
            ->where('created_at', '>=', now()->subDay())
            ->exists();

        if (!$recentView) {
            $tema->views()->create(['ip_address' => $ipAddress]);
            $tema->increment('views');
        }

        return response()->json(['views' => $tema->views_count]);
    }
}
