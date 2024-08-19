<?php

namespace App\Http\Controllers\Admin\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Post\PostSlugRequest;
use App\Http\Requests\Admin\Post\PostStoreRequest;
use App\Http\Requests\Admin\Post\PostUpdateRequest;
use App\Models\Post;
use App\Models\Tag;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:SuperAdmin|Admin|Writer']);
    }
    
    /*
        Fungsi menampilkan data artikel
    */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Post::select('id', 'title', 'meta_title', 'slug', 'is_active', 'created_at', 'updated_at')
                ->where('post_type', 'post')
                ->withTotalVisitCount()
                ->limit(100)
                ->get();

            return DataTables::of($data)
                ->addColumn('action', function ($row) {
                    $actions = '<a href="' . route('post.show', $row->slug) . '" target="_blank" class="edit btn btn-info btn-xs"><i class="fas fa-eye"></i> View</a>';
                    $actions .= '<a href="' . route('admin.post.edit', $row->id) . '" class="edit btn btn-success btn-xs ms-2"><i class="fas fa-edit"></i> Edit</a>';
                    $actions .= '<a href="javascript:deleteRow(' . $row->id . ');" class="delete btn btn-danger btn-xs ms-2"><i class="fas fa-trash-alt"></i> Delete</a>';
                    return $actions;
                })
                ->addColumn('title', function ($row) {
                    return Str::limit($row->title, 50, '...');
                })
                ->addColumn('meta_title', function ($row) {
                    return Str::limit($row->meta_title, 30, '...');
                })
                ->addColumn('visitor_counter', function ($row) {
                    return $row->visit_count_total;
                })
                ->addColumn('slug', function ($row) {
                    return Str::limit($row->slug, 30, '...');
                })
                ->editColumn('is_active', function ($row) {
                    return '<span class="badge badge-sm bg-' . ($row->is_active ? 'success' : 'danger') . '">' . ($row->is_active ? 'Aktif' : 'Non Aktif') . '</span>';
                })
                ->rawColumns(['action', 'is_active', 'title', 'title', 'slug'])
                ->make(true);
        }

        return view('dashboard_admin.post.view_post');
    }

    /*
        Fungsi menampilkan form tambah artikel
    */
    public function create()
    {
        return view('dashboard_admin.post.create_post');
    }

    /*
        Fungsi menyimpan data artikel
    */
    public function store(PostStoreRequest $request)
    {
        $fileName = null;

        DB::beginTransaction();
        try {

            if ($request->hasFile('thumbnail')) {
                $fileName = $this->uploadImage($request->thumbnail);
            }

            $post = Post::create([
                'author_id' => auth()->id(),
                'post_type' => 'post',
                'title' => $request->title,
                'meta_title' => $request->meta_title,
                'slug' => $request->slug,
                'thumbnail' => $fileName,
                // 'summary', => str_limit($request->)
                'body' => htmlentities($request->body),
                'is_active' => $request->is_active,
            ]);

            $post->categories()->attach($request->categories);

            $tags = explode(',', $request->tags);

            foreach ($tags as $item) {
                $existsTag = Tag::where('slug', Str::slug($item))->first();
                if (!$existsTag) {
                    $tag = Tag::create([
                        'title' => $item,
                        'meta_title' => $item,
                        'slug' => Str::slug($item),
                    ]);

                    $post->tags()->attach($tag->id);
                } else {
                    $post->tags()->attach($existsTag->id);
                }
            }

            DB::commit();

            return to_route('admin.post.view')->with('success', 'Berhasil menambah data artikel');
        } catch (Exception $e) {
            DB::rollBack();
            if ($fileName) {
                $this->deleteExistsImage($fileName);
            }
            return back()->with('error', 'Gagal menambah data artikel');
        }
    }

    /*
        Fungsi menampilkan form edit artikel
    */
    public function edit($id)
    {
        $data = Post::findOrFail($id);
        $data->load(['categories', 'tags']);
        $list_categories = $data->categories->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->title,
            ];
        });
        $list_tags = implode(',', $data->tags->pluck('title')->toArray());
        $data->body = html_entity_decode($data->body, ENT_COMPAT);
        return view('dashboard_admin.post.edit_post', compact('data', 'list_categories', 'list_tags'));
    }

    /*
        Fungsi menyimpan data artikel
    */
    public function update(PostUpdateRequest $request, $id)
    {
        $fileName = null;

        DB::beginTransaction();
        try {
            $post = Post::findOrFail($id);
            $fileName = $post->thumbnail;

            if ($request->hasFile('thumbnail')) {
                $fileName = $this->uploadImage($request->thumbnail);
            }

            $post->update([
                'author_id' => auth()->id(),
                'title' => $request->title,
                'meta_title' => $request->meta_title,
                'thumbnail' => $fileName,
                'body' => htmlentities($request->body),
                'is_active' => $request->is_active,
            ]);

            $post->categories()->syncWithoutDetaching($request->categories);

            $tags = explode(',', $request->tags);

            foreach ($tags as $item) {
                $existsTag = Tag::where('slug', Str::slug($item))->first();
                if (!$existsTag) {
                    $tag = Tag::create([
                        'title' => $item,
                        'meta_title' => $item,
                        'slug' => Str::slug($item),
                    ]);

                    $post->tags()->syncWithoutDetaching($tag->id);
                } else {
                    $post->tags()->syncWithoutDetaching($existsTag->id);
                }
            }

            DB::commit();

            return to_route('admin.post.view')->with('success', 'Berhasil mengupdate data artikel');
        } catch (Exception $e) {
            DB::rollBack();
            if ($fileName) {
                $this->deleteExistsImage($fileName);
            }
            return back()->with('error', 'Gagal mengupdate data artikel');
        }
    }

    /*
        Fungsi menghapus data kategori
    */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $post = Post::findOrFail($id);
            $fileName = $post->thumbnail;
            $post->delete();

            DB::commit();

            if ($fileName) {
                $this->deleteExistsImage($fileName);
            }

            return to_route('admin.post.view')->with('success', 'Berhasil menghapus data artikel');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus data artikel');
        }
    }

    protected function uploadImage($image)
    {
        // create new manager instance with desired driver
        $manager = new ImageManager(new Driver());
        // reading path image
        $image = $manager->read($image->getRealPath());
        // encoding jpeg data
        $encoded = $image->scale(height: 300)->toWebp(90); // 300
        $mimeTypes = $encoded->mimetype();
        $extension = explode('/', $mimeTypes)[1];
        $fileName = 'thumb-' . time() . '.' . $extension;
        Storage::disk('local')->put('public/images/thumbnail/' . $fileName, $encoded, 'public');

        return $fileName;
    }

    protected function deleteExistsImage($image)
    {
        $file = 'public/images/thumbnail/' . $image;
        if (Storage::exists($file)) {
            Storage::delete($file);
        }
    }

    public function generateSlug(PostSlugRequest $request)
    {
        $slug = '';
        $existsPost = Post::where('slug', Str::slug($request->title))->first();
        if ($existsPost) {
            $slug = $existsPost->slug;
            $slug .= Carbon::now()->format('Ymd') . '-' . rand(0, 9999);
        } else {
            $slug = Str::slug($request->title);
        }

        return response()->json($slug);
    }

    public function deleteThumbnail($id)
    {
        $data = Post::findOrFail($id);
        $file = 'public/images/thumbnail/' . $data->thumbnail;
        $data->update([
            'thumbnail' => null
        ]);
        if (Storage::exists($file)) {
            Storage::delete($file);
        }

        return to_route('admin.post.edit', $id);
    }
}
