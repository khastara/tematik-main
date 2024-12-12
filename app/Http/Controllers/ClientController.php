<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ClientController extends Controller
{
    public function getSettings ()
    {
        try {
            return response()->json([
                'status' => true,
                'data' => \App\Models\Setting::get()->toArray(), 
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => true,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function listTema (Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('perPage', 10);
        try {
            $ori = \App\Models\Tema::query()
                ->where('active',1)
                ->when($search, function ($query) use ($search) {
                    $query->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"]);
                });
            if ($request->cat) {
                $cat = \App\Models\Category::where('slug','=', $request->cat)->first();
                $ori = $ori->where('category_id',$cat->id);
            }
            if ($request->id) {
                $tema = \app\Models\Tema::where('path',$request->id)->first();
                $ori = $ori->where('id','!=',$tema->id);
            }
            if ($request->order) {
                $ori = $ori->orderBy('name', $request->order);
            }
            if ($request->view) {
                $ori = $ori->where('views','>=',0)
                    ->orderBy('views','desc');
            }
            $total = $ori->count();
            $tema = $ori->paginate($perPage < 0 ? 1000000 : $perPage)
                ->appends(['search' => $search, 'perPage' => $perPage]);
                
            $collections = $tema->getCollection()->map(function ($item) {
                return [
                    'name' => $item->name,
                    'description' => $item->description,
                    'path' => $item->path,
                    'image' => $item->image,
                    'views' => $item->views,
                    'category' => $item->category->title,
                    'cat_slug' => $item->category->slug
                ];
            });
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

    public function listCategory (Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('perPage', 10);

        try {
            $ori = \App\Models\Category::query()
                ->when($search, function ($query) use ($search) {
                    $query->whereRaw('LOWER(title) LIKE ?', ["%{$search}%"]);
                })
                ->whereHas('tema');
            $total = $ori->count();
            $cats = $ori->paginate($perPage)
                ->appends(['search' => $search, 'perPage' => $perPage]);
                
            $collections = $cats->getCollection()->map(function ($item) {
                return [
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

    public function temaDetail (Request $request, $path)
    {
        try {
            $tema = \App\Models\Tema::where('path',$path)->where('active',1)->first();
            $desc = $tema->konten->where('tema_description', 1)->select(
                'title',
                'type',
                'description',
                'image',
                'editorial',
                'video',
                'file',
                'writer'
            )->first();
            $jurnalsAndBuku = $tema->konten()
                ->where('tema_description', 0)
                ->whereIn('type', ['jurnal', 'buku'])
                ->limit(3)->get()->map(function($item) {
                    return [
                        'title' => $item->title,
                        'id' => $this::generateIdWithRandomString($item->id),
                        'slug' => Str::slug($item->title,'-'),
                        'type' => $item->type,
                        'description' => $item->description,
                        'image' => $item->image,
                        'editorial' => $this::trimHtmlString($item->editorial, 150),
                        'video' => $item->video,
                        'file' => $item->file,
                        'writer' => $item->writer,
                        'created_at' => $item->created_at
                    ];
                });
            return response()->json([
                'status' => true,
                'data' => [
                    'detail' => $tema ? [
                            'name' => $tema->name,
                            'id' => $this::generateIdWithRandomString($tema->id),
                            'description' => $tema->description,
                            'path' => $tema->path,
                            'info' => $tema->add_info,
                            'sub' => $tema->sub_info,
                            'tokoh' => $tema->tokoh,
                            'address' => $tema->address,
                            'image' => $tema->image,
                            'bg' => $tema->bg_banner,
                            'pattern_1' => $tema->pattern_1,
                            'pattern_2' => $tema->pattern_2,
                            'color_1' => $tema->color_1,
                            'color_2' => $tema->color_2,
                            'web_title' => $tema->web_title,
                            'email' => $tema->email,
                            'twitter' => $tema->twitter,
                            'ig' => $tema->ig,
                            'fb' => $tema->fb,
                            'youtube' => $tema->youtube
                    ] : [],
                    'desc' => $desc ?? null,
                    'groups' => [
                        'article' => $this->getKonten($tema, 'article', 3),
                        'image' => $this->getKonten($tema, 'image', 10),
                        'video' => $this->getKonten($tema, 'video', 10),
                        'jurnal_buku' => $jurnalsAndBuku
                    ],
                ]
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function viewCount($path)
    {
        $ipAddress = request()->ip();
        $tema = \App\Models\Tema::where('path',$path)->first();
        $viewed = $tema->views()->where('ip_address', $ipAddress)
            ->where('created_at', '>=', now()->subDay()) // Change interval as needed
            ->exists();

        if (!$viewed) {
            $tema->views()->create(['ip_address' => $ipAddress]);
            $tema->increment('views');
        }
    }

    public function listKonten (Request $request, $path)
    {
        $tema = \App\Models\Tema::where('path',$path)->first();
        $search = $request->input('search');
        $perPage = $request->input('perPage', 10);
        try {
            $ori = \App\Models\Konten::query()
                ->where('tema_id', $tema->id)
                ->where('type', $request->type ?? 'article')
                ->where('tema_description', 0)
                ->when($search, function ($query) use ($search) {
                    $query->whereRaw('LOWER(title) LIKE ?', ["%{$search}%"]);
                });
            $total = $ori->count();
            $konten = $ori->paginate($perPage)
                ->appends(['search' => $search, 'perPage' => $perPage]);
            $collections = $konten->getCollection()->map(function($item) {
                return [
                    'title' => $item->title,
                    'id' => $this::generateIdWithRandomString($item->id),
                    'slug' => Str::slug($item->title,'-'),
                    'type' => $item->type,
                    'description' => $item->description,
                    'image' => $item->image,
                    'editorial' => $this::trimHtmlString($item->editorial, 150),
                    'video' => $item->video,
                    'file' => $item->file,
                    'writer' => $item->writer,
                    'created_at' => $item->created_at
                ];
            });
            return response()->json([
                'status' => true,
                'data' => $collections, 
                'currentPage' => $konten->currentPage(),
                'lastPage' => $konten->lastPage(),
                'total_data' => $total
            ], 200);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => true,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function getKontenDetail ($rand)
    {
        try{
            $id = $this::retrieveOriginalId($rand);
            $detail = \App\Models\Konten::with(['meta' => function ($query) {
                $query->select('konten_id','meta_key', 'meta_value'); 
            }])->where('id',$id);
            $related = \App\Models\Konten::where('id','<>',$id)
            ->where('tema_id',$detail->first()->tema_id)
            ->where('type',$detail->first()->type)
            ->where('tema_description',0)
            ->inRandomOrder()
            ->limit(3)->get()->map(function($item) {
                return [
                    'title' => $item->title,
                    'id' => $this::generateIdWithRandomString($item->id),
                    'slug' => Str::slug($item->title,'-'),
                    'type' => $item->type,
                    'image' => $item->image,
                    'video' => $item->video,
                    'editorial' => $this::trimHtmlString($item->editorial, 150),
                    'file' => $item->file,
                    'writer' => $item->writer,
                    'created_at' => $item->created_at
                ];
            });
            $item = $detail->first();
            return response()->json([
                'status' => true,
                'data' => [
                    'detail' => [
                        'title' => $item->title,
                        'slug' => Str::slug($item->title,'-'),
                        'type' => $item->type,
                        'image' => $item->image,
                        'video' => $item->video,
                        'description' => $item->description,
                        'editorial' => $this::trimHtmlString($item->editorial, 150),
                        'file' => $item->file,
                        'writer' => $item->writer,
                        'created_at' => $item->created_at
                    ],
                    'meta' => $item->meta,
                    'related' => $related
                ]
            ], 200);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => true,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function saveContact (Request $request)
    {
        try {
            $validate = Validator::make($request->all(), [
                'name' => 'required|string|min:5|max:255',
                'email' => 'required|string|lowercase|email:strict|max:255',
                'phone' => 'required|numeric',
                'message' => 'required'
            ],
            [
                'name.min' => 'Nama minimal 5 karakter',
                'email.email' => 'Email tidak valid',
                'required' => 'Silakan isi data terlebih dahulu'
            ]);

            if($validate->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation error',
                    'errors' => $validate->errors()
                ], 422);
            }

            DB::beginTransaction();
                \App\Models\Contact::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone ?? null,
                    'message' => $request->message
                ]);
            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'success save data',
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function getPage (Request $request, $slug)
    {
        try {
            $detail = \App\Models\Page::where('slug', $slug);
            return response()->json([
                'status' => true,
                'data' => [
                    'detail' => $detail->select(
                        'title',
                        'description',
                        'image',
                        'content'
                    )->first(),
                ]
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    private function getKonten ($tema, $type, $limit)
    {
        return $tema->konten()
        ->where('tema_description', 0)
        ->where('type', $type)
        ->limit($limit)
        ->get()->map(function($item) {
            return [
                'title' => $item->title,
                'id' => $this::generateIdWithRandomString($item->id),
                'slug' => Str::slug($item->title,'-'),
                'type' => $item->type,
                'description' => $item->description,
                'image' => $item->image,
                'editorial' => $this::trimHtmlString($item->editorial, 150),
                'video' => $item->video,
                'file' => $item->file,
                'writer' => $item->writer,
                'created_at' => $item->created_at
            ];
        });
    }

    static function trimHtmlString($string, $limit) {
        $cleanedString = strip_tags($string);
        if (Str::length($cleanedString) <= $limit) {
            return $cleanedString;
        }
        $trimmed = substr($cleanedString, 0, $limit);
        $lastSpace = strrpos($trimmed, ' ');
        if ($lastSpace !== false) {
            $trimmed = substr($trimmed, 0, $lastSpace);
        }
        return $trimmed; 
    }

    static function generateIdWithRandomString($id) {
        $randomString = Str::random(10); // Generate a random string of length 10
    
        // Convert the ID to a string to easily manipulate it
        $idString = (string) $id;
    
        // Get the first digit
        $firstDigit = substr($idString, 0, 1); 
        // Get the rest of the digits (if any)
        $remainingDigits = substr($idString, 1); 
    
        // Combine the first digit, random string, and remaining digits
        $generatedId = $firstDigit . $randomString . $remainingDigits;
    
        return $generatedId;
    }

    static function retrieveOriginalId($generatedId) {
        // Extract the first digit
        $firstDigit = substr($generatedId, 0, 1);
        
        // Find the position of the first digit in the original ID string
        // The remaining digits will be after the length of the random string
        $randomStringLength = 10; // Length of the random string
        $remainingDigits = substr($generatedId, 1 + $randomStringLength); // Get remaining digits after the random string
    
        // Concatenate the first digit and remaining digits to form the original ID
        $originalId = $firstDigit . $remainingDigits;
    
        return $originalId;
    }
}
