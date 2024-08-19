<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Page\PageStoreRequest;
use App\Http\Requests\Admin\Page\PageUpdateRequest;
use App\Http\Requests\Admin\Post\PostSlugRequest;
use App\Models\Post;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class PageController extends Controller
{

    public function __construct()
    {
        $this->middleware(['role:SuperAdmin|Admin']);
    }
    
    /*
        Fungsi menampilkan data halaman
    */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Post::select('id', 'title', 'meta_title', 'slug', 'is_active', 'created_at', 'updated_at')
                ->where('post_type', 'page')
                ->limit(100)
                ->get();

            return DataTables::of($data)
                ->addColumn('action', function ($row) {
                    $actions = '<a href="' . route('page.show', $row->slug) . '" target="_blank" class="edit btn btn-info btn-xs"><i class="fas fa-eye"></i> View</a>';
                    $actions .= '<a href="' . route('admin.page.edit', $row->id) . '" class="edit btn btn-success btn-xs ms-2"><i class="fas fa-edit"></i> Edit</a>';
                    $actions .= '<a href="javascript:deleteRow(' . $row->id . ');" class="delete btn btn-danger btn-xs ms-2"><i class="fas fa-trash-alt"></i> Delete</a>';
                    return $actions;
                })
                ->addColumn('title', function ($row) {
                    return Str::limit($row->title, 50, '...');
                })
                ->addColumn('meta_title', function ($row) {
                    return Str::limit($row->meta_title, 30, '...');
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

        return view('dashboard_admin.page.view_page');
    }

    /*
        Fungsi menampilkan form tambah halaman
    */
    public function create()
    {
        return view('dashboard_admin.page.create_page');
    }

    /*
        Fungsi menyimpan data halaman
    */
    public function store(PageStoreRequest $request)
    {
        $fileName = null;

        DB::beginTransaction();
        try {

            if ($request->hasFile('thumbnail')) {
                $fileName = $this->uploadImage($request->thumbnail);
            }

            $post = Post::create([
                'author_id' => auth()->id(),
                'post_type' => 'page',
                'title' => $request->title,
                'meta_title' => $request->meta_title,
                'slug' => $request->slug,
                'thumbnail' => $fileName,
                'body' => htmlentities($request->body),
                'is_active' => $request->is_active,
            ]);

            DB::commit();

            return to_route('admin.page.view')->with('success', 'Berhasil menambah data halaman');
        } catch (Exception $e) {
            DB::rollBack();
            if ($fileName) {
                $this->deleteExistsImage($fileName);
            }
            return back()->with('error', 'Gagal menambah data halaman' .$e->getMessage());
        }
    }

    /*
        Fungsi menampilkan form edit halaman
    */
    public function edit($id)
    {
        $data = Post::findOrFail($id);
        $data->body = html_entity_decode($data->body, ENT_COMPAT);
        return view('dashboard_admin.page.edit_page', compact('data'));
    }

    /*
        Fungsi menyimpan data halaman
    */
    public function update(PageUpdateRequest $request, $id)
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

            DB::commit();

            return to_route('admin.page.view')->with('success', 'Berhasil mengupdate data halaman');
        } catch (Exception $e) {
            DB::rollBack();
            if ($fileName) {
                $this->deleteExistsImage($fileName);
            }
            return back()->with('error', 'Gagal mengupdate data halaman');
        }
    }

    /*
        Fungsi menghapus data halaman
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

            return to_route('admin.page.view')->with('success', 'Berhasil menghapus data halaman');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus data halaman');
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

        return to_route('admin.page.edit', $id);
    }
}
