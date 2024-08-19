<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Gallery\GalleryStoreRequest;
use App\Http\Requests\Admin\Gallery\GalleryUpdateRequest;
use App\Models\Album;
use App\Models\AlbumImage;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Yajra\DataTables\Facades\DataTables;

class GalleryPhotoController extends Controller
{

    const PATH_THUMBNAIL = 'public/images/gallery/thumbnail/';
    const HEIGHT_THUMBNAIL = 300;
    const PATH_PHOTO = 'public/images/gallery/';
    const HEIGHT_PHOTO = 1080;

    public function __construct()
    {
        $this->middleware(['role:SuperAdmin|Admin']);
    }

    /*
        Fungsi menampilkan data album
    */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Album::select('id', 'name', 'cover_image', 'created_at', 'updated_at')
                ->limit(100)
                ->get();

            return DataTables::of($data)
                ->addColumn('action', function ($row) {
                    $actions = '<a href="' . route('admin.album.edit', $row->id) . '" class="edit btn btn-success btn-xs ms-2"><i class="fas fa-edit"></i> Edit</a>';
                    $actions .= '<a href="javascript:deleteRow(' . $row->id . ');" class="delete btn btn-danger btn-xs ms-2"><i class="fas fa-trash-alt"></i> Delete</a>';
                    return $actions;
                })
                ->addColumn('cover_image', function ($row) {
                    return '<image src="'. asset('storage/images/gallery/thumbnail/' . $row->cover_image) . '" loading="lazy" class="img-thumbnail object-fit-cover" width="65px" height="65px" />'; 
                })
                ->rawColumns(['action', 'cover_image'])
                ->make(true);
        }

        return view('dashboard_admin.album.view_album');
    }

    /*
        Fungsi menampilkan form tambah album
    */
    public function create()
    {
        return view('dashboard_admin.album.create_album');
    }

    /*
        Fungsi menyimpan data album
    */
    public function store(GalleryStoreRequest $request)
    {
        $fileName = null;

        DB::beginTransaction();
        try {

            if ($request->hasFile('cover_image')) {
                $fileName = $this->uploadImage($request->cover_image, self::PATH_THUMBNAIL, self::HEIGHT_THUMBNAIL);
            }

            $album = Album::create([
                'name' => $request->name,
                'cover_image' => $fileName,
            ]);

            DB::commit();

            return to_route('admin.album.edit', $album->id)->with('success', 'Berhasil menambah data album');
        } catch (Exception $e) {
            DB::rollBack();
            if ($fileName) {
                $this->deleteExistsImage($fileName, self::PATH_THUMBNAIL);
            }
            return back()->with('error', 'Gagal menambah data album');
        }
    }

    /*
        Fungsi menampilkan form edit album
    */
    public function edit($id)
    {
        $data = Album::findOrFail($id);
        $listImages = AlbumImage::where('album_id', $id)->get();
        return view('dashboard_admin.album.edit_album', compact('data', 'listImages'));
    }

    /*
        Fungsi menyimpan data album
    */
    public function update(GalleryUpdateRequest $request, $id)
    {
        $coverImage = null;
        $coverImageExist = null;
        $imageUpload = [];

        DB::beginTransaction();
        try {
            $album = Album::findOrFail($id);
            $coverImageExist = $album->cover_image;

            if ($request->hasFile('cover_image')) {
                $coverImage = $this->uploadImage($request->cover_image, self::PATH_THUMBNAIL, self::HEIGHT_THUMBNAIL);
            }

            $album->update([
                'name' => $request->name,
                'cover_image' => $request->hasFile('cover_image') ? $coverImage : $coverImageExist,
            ]);

            // loop image
            if ($request->has('image') && count($request->image) > 0) {
                foreach ($request->image as $key => $itemImage) {
                    $imagePath = $this->uploadImage($itemImage, self::PATH_PHOTO, self::HEIGHT_PHOTO);
                    array_push($imageUpload, $imagePath);
                    if ($imagePath) {
                        $album->images()->create([
                            'image' => $imagePath
                        ]);
                    }
                }
            }

            DB::commit();

            if ($request->hasFile('cover_image')) {
                if ($coverImageExist) {
                    $this->deleteExistsImage($coverImageExist, self::PATH_THUMBNAIL);
                }
            }

            return to_route('admin.album.view')->with('success', 'Berhasil mengupdate data album');
        } catch (Exception $e) {
            DB::rollBack();
            if ($coverImageExist) {
                $this->deleteExistsImage($coverImageExist, self::PATH_THUMBNAIL);
            }
            if (count($imageUpload) > 0) {
                foreach ($imageUpload as $item) {
                    $this->deleteExistsImage($item, self::PATH_PHOTO);
                }
            }
            return back()->with('error', 'Gagal mengupdate data album');
        }
    }

    /*
        Fungsi menghapus data album
    */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $album = Album::findOrFail($id);
            $fileName = $album->cover_image;
            $listImages = AlbumImage::where('album_id', $id)->get();
            $album->delete();

            DB::commit();

            if ($fileName) {
                $this->deleteExistsImage($fileName, self::PATH_THUMBNAIL);
            }

            if ($listImages) {
                foreach ($listImages as $itemImage) {
                    $this->deleteExistsImage($itemImage->image, self::PATH_PHOTO);
                }
            }

            return to_route('admin.album.view')->with('success', 'Berhasil menghapus data album');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus data album');
        }
    }

    public function deleteImage($id)
    {
        $data = AlbumImage::findOrFail($id);
        $this->deleteExistsImage($data->image, self::PATH_PHOTO);
        $data->delete();

        return to_route('admin.album.edit', $data->album_id);
    }

    protected function uploadImage($image, $path, $heightScale = 512)
    {
        // create new manager instance with desired driver
        $manager = new ImageManager(new Driver());
        // reading path image
        $image = $manager->read($image->getRealPath());
        // encoding jpeg data
        $encoded = $image->scale(height: $heightScale)->toWebp(90); // 300
        $mimeTypes = $encoded->mimetype();
        $extension = explode('/', $mimeTypes)[1];
        $fileName = 'img-' . time() . str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT) . '.' . $extension;
        Storage::disk('local')->put($path . $fileName, $encoded, 'public');

        return $fileName;
    }

    protected function deleteExistsImage($image, $path)
    {
        $file = $path . $image;
        if (Storage::exists($file)) {
            Storage::delete($file);
        }
    }

}
