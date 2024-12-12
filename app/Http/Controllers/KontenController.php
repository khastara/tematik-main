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

class KontenController extends Controller
{
    public function list (Request $request, \App\Models\Tema $id)
    {
        if (!Gate::allows('viewAny', \App\Models\Konten::class, \App\Models\User::class)) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to view Tema Konten.'
            ], 422);
        }

        $search = $request->input('search');
        $perPage = $request->input('perPage', 10);
        $orderby = $request->input('orderBy') ?: 'created_at';
        $order = $request->input('order') ?: 'DESC';
        try {
            $ori = \App\Models\Konten::query()
                ->where('tema_id', $id->id)
                ->when($search, function ($query) use ($search) {
                    $query->whereRaw('LOWER(title) LIKE ?', ["%{$search}%"]);
                })->orderBy($orderby,$order);
            if ($request->has('kid')) {
                return response()->json([
                    'status' => true,
                    'data' => $ori->with('meta')->where('id',$request->kid)->first(), 
                ], 200);
            } else {
                $total = $ori->count();
                $konten = $ori->paginate($perPage)
                    ->appends(['search' => $search, 'perPage' => $perPage]);
                    
                $collections = $konten->getCollection();
                return response()->json([
                    'status' => true,
                    'data' => $collections, 
                    'currentPage' => $konten->currentPage(),
                    'lastPage' => $konten->lastPage(),
                    'total_data' => $total
                ], 200);
            }
        } catch (\Throwable $th) {
            return response()->json([
                'status' => true,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function add (Request $request, \App\Models\Tema $id)
    {
        if (!Gate::allows('create', \App\Models\Konten::class,\App\Models\User::class)) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to create tema konten.'
            ], 422);
        }
        
        $validate = Validator::make($request->all(), [
            'title' => 'required',
            'type' => 'required|in:article,image,video,jurnal,buku',
            'writer' => 'required_if:type,article',
            'image' => 'required_if:type,image,article|file|mimes:jpg,png',
            'video' => 'required_if:type,video',
            'file' => 'required_if:type,jurnal,buku|file|mimes:pdf,doc,docx',
            'metas' => 'sometimes|array',
            'metas.*.key' => 'required_with:metas.*',
        ],
        [
            'required' => 'Silakan isi data terlebih dahulu',
            'required_if' => 'Silakan isi data terlebih dahulu',
            'min' => 'Hanya boleh min :min karakter',
            'max' => 'Hanya boleh max :max karakter',
            'file' => 'Harus dalam bentuk file',
            'mimes' => 'Hanya boleh file format JPG/PNG',
            'metas.*.key' => 'Nama Meta Data tidak boleh kosong'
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
            if ($request->hasFile('image') && in_array($request->type,['article','image'])){
                $name = now()->timestamp.".{$request->image->getClientOriginalName()}";
                $filename = $request->image->storeAs('assets/tema/konten/image', $name, 'public');
            } else if ($request->hasFile('video') && $request->type == 'video'){
                $name = now()->timestamp.".{$request->video->getClientOriginalName()}";
                $filename = $request->video->storeAs('assets/tema/konten/video', $name, 'public');
            } else if ($request->hasFile('file') && in_array($request->type,['jurnal','buku'])){
                $name = now()->timestamp.".{$request->file->getClientOriginalName()}";
                $filename = $request->file->storeAs('assets/tema/konten/file', $name, 'public');
            }
            DB::beginTransaction();
                $konten = \App\Models\Konten::create([
                    'title' => $request->title,
                    'type' => $request->type,
                    'description' => !in_array($request->type,['image','video']) ? null : ($request->desc ?? null),
                    'editorial' => !in_array($request->type,['article','jurnal','buku']) ? null : ($request->editorial ?? null),
                    'writer' => !in_array($request->type,['article','jurnal','buku']) ? null :  ($request->writer ?? null),
                    'video' => $request->type != 'video' ? null : ($request->hasFile('video') ? $filename : $request->video),
                    'image' => !in_array($request->type,['article','image']) ? null : $filename,
                    'file' => !in_array($request->type,['jurnal','buku']) ? null : $filename,
                    'tema_id' => $id->id
                ]); 
                if ($request->set_desc) $konten->desc();
                
                if ($request->input('metas')) {
                    $fields = $request->input('metas');
                    foreach ($fields as $field) {
                        $konten->setMeta($field['key'],$field['val']);
                    }
                }
            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Konten Tema Created Successfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => true,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function update (Request $request, \App\Models\Konten $id)
    {
        if (!Gate::allows('update', \App\Models\Konten::class, \App\Models\User::class)) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to update tema konten.'
            ], 422);
        }
        
        $validate = Validator::make($request->all(), [
            'title' => 'required',
            'type' => 'required',
            'writer' => 'required_if:type,article',
            'image' => 'nullable|file|mimes:jpg,png',
            'video' => 'required_if:type,video',
            'file' => 'nullable|file|mimes:pdf,doc,docx',
            'metas' => 'sometimes|array',
            'metas.*.key' => 'required_with:metas.*'
        ],
        [
            'required' => 'Silakan isi data terlebih dahulu',
            'required_if' => 'Silakan isi data terlebih dahulu',
            'file' => 'Harus dalam bentuk file',
            'mimes' => 'Hanya boleh file format JPG/PNG',
            'metas.*.key' => 'Nama Meta Data tidak boleh kosong'
        ]);

        if($validate->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'validation error form',
                'errors' => $validate->errors()
            ], 422);
        }

        try {
            $filename = in_array($id->type,['image','article']) ? $id->image : (in_array($id->type,['jurnal','buku']) ? $id->file : $id->video);
            if ($request->hasFile('image') && in_array($id->type,['article','image'])){
                $name = now()->timestamp.".{$request->image->getClientOriginalName()}";
                $filename = $request->image->storeAs('assets/tema/konten/image', $name, 'public');
            }
            if ($request->hasFile('video') && $id->type == 'video'){
                $name = now()->timestamp.".{$request->video->getClientOriginalName()}";
                $filename = $request->video->storeAs('assets/tema/konten/video', $name, 'public');
            }
            if ($request->hasFile('file') && in_array($id->type,['jurnal','buku'])){
                $name = now()->timestamp.".{$request->file->getClientOriginalName()}";
                $filename = $request->file->storeAs('assets/tema/konten/file', $name, 'public');
            }
            DB::beginTransaction();
                if ($request->set_desc) $id->desc();
                $id->update([
                    'title' => $request->title,
                    'description' => !in_array($id->type,['image','video']) ? null : ($request->desc ?? null),
                    'editorial' => !in_array($id->type,['article','jurnal','buku']) ? null : ($request->editorial ?? null),
                    'writer' => !in_array($id->type,['article','jurnal','buku']) ? null :  ($request->writer ?? null),
                    'video' => $id->type != 'video' ? null : ($request->hasFile('video') ? $filename : $request->video),
                    'image' => !in_array($id->type,['article','image']) ? null : $filename,
                    'file' => !in_array($id->type,['jurnal','buku']) ? null : $filename,
                    'tema_description' => $request->set_desc
                ]);
                if ($request->input('metas')) {
                    $fields = $request->input('metas');
                    
                    $keys = [];
                    foreach ($fields as $field) {
                        array_push($keys,$field['key']);
                        $id->setMeta($field['key'],$field['val']);
                    }
                    $id->deleteMissingMeta($keys);
                }
            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Konten Updated Successfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => true,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function delete (Request $request, \App\Models\Konten $id)
    {
        if (!Gate::allows('delete', \App\Models\Konten::class, \App\Models\User::class)) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to delete konten.'
            ], 422);
        }
        try {
            $id->forceDelete();
            return response()->json([
                'status' => true,
                'message' => 'Konten Deleted Successfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => true,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function importcsv (Request $request, \App\Models\Tema $id)
    {
        if (!Gate::allows('create', \App\Models\Konten::class,\App\Models\User::class)) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to import tema konten.'
            ], 422);
        }
        
        $validate = Validator::make($request->all(), [
            'import_csv' => 'required',
        ]);

        if($validate->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'validation error form',
                'errors' => $validate->errors()
            ], 422);
        }
        
        try {
            $file = $request->file('import_csv');
            $handle = fopen($file->path(), 'r');
            $fields = explode(',',$request->columns);
            //skip the header row
            fgetcsv($handle,null, ";");
            while(!feof($handle))
            {
                for($i = 0; $i<1000; $i++)
                {
                    $data = fgetcsv($handle);
                    if($data === false)
                    {
                        break;
                    }
                    DB::beginTransaction();
                        $konten = \App\Models\Konten::create([
                            'title' => $data[intval($request->judul)],
                            'type' => $request->type,
                            'description' => intval($request->description) ? $data[intval($request->description)] : null,
                            'editorial' => intval($request->editorial) ? $data[intval($request->editorial)] : null,
                            'writer' => intval($request->writer) ? str_replace('\n', "",$data[intval($request->writer)]) : null,
                            'video' => intval($request->video) ? $this->checkData($request->type,$data[intval($request->video)]) : null,
                            'image' => intval($request->image) ? $this->checkData($request->type == 'article' ? 'image' : $request->type,$data[intval($request->image)]) : null,
                            'file' => intval($request->file) ? $this->checkData($request->type,$data[intval($request->file)]) : null,
                            'tema_id' => $id->id
                        ]); 
                        foreach ($fields as $field) {
                            $temp = explode('-',$field);
                            $konten->setMeta(trim($temp[0]),strpos(str_replace('\n', "\n",$data[$temp[1]]), "\n") === false ? $data[$temp[1]] : '');
                        }
                    DB::commit();
                }
            }
            fclose($handle);
            return response()->json([
                'status' => true,
                'message' => 'Konten Tema Created Successfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => true,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    function checkData ($type, $data)
    {
        $exist = strpos(str_replace('\n', "\n",$data), "\n") === false  ? $data : null;
        $temp = 'assets/tema/konten/'.(in_array($type,['image','video']) ? $type : 'file').'/';
        return $exist ? ($temp.$exist) : null;
    }
}
