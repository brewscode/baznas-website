<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BankList\BankListStoreRequest;
use App\Http\Requests\Admin\BankList\BankListUpdateRequest;
use App\Models\BankList;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Yajra\DataTables\Facades\DataTables;

class BankListController extends Controller
{
    const PATH_THUMBNAIL = 'public/images/bank/';
    const HEIGHT_THUMBNAIL = 300;

    public function __construct()
    {
        $this->middleware(['role:SuperAdmin|Admin']);
    }

    /*
        Fungsi menampilkan data list bank
    */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = BankList::select('id', 'name', 'code', 'account_number', 'account_name', 'image', 'created_at', 'updated_at')
                ->limit(100)
                ->get();

            return DataTables::of($data)
                ->addColumn('action', function ($row) {
                    $actions = '<a href="' . route('admin.bank_list.edit', $row->id) . '" class="edit btn btn-success btn-xs ms-2"><i class="fas fa-edit"></i> Edit</a>';
                    $actions .= '<a href="javascript:deleteRow(' . $row->id . ');" class="delete btn btn-danger btn-xs ms-2"><i class="fas fa-trash-alt"></i> Delete</a>';
                    return $actions;
                })
                ->addColumn('image', function ($row) {
                    return '<image src="' . asset('storage/images/bank/' . $row->image) . '" loading="lazy" class="img-thumbnail object-fit-cover" width="65px" height="65px" />';
                })
                ->rawColumns(['action', 'image'])
                ->make(true);
        }

        return view('dashboard_admin.bank_list.view_bank_list');
    }

    /*
        Fungsi menampilkan form tambah list bank
    */
    public function create()
    {
        return view('dashboard_admin.bank_list.create_bank_list');
    }

    /*
        Fungsi menyimpan data list bank
    */
    public function store(BankListStoreRequest $request)
    {
        $fileName = null;

        DB::beginTransaction();
        try {

            if ($request->hasFile('image')) {
                $fileName = $this->uploadImage($request->image, self::PATH_THUMBNAIL, self::HEIGHT_THUMBNAIL);
            }

            $bank = BankList::create([
                'name' => $request->name,
                'code' => $request->code,
                'account_number' => $request->account_number,
                'account_name' => $request->account_name,
                'image' => $fileName,
            ]);

            DB::commit();

            return to_route('admin.bank_list.view')->with('success', 'Berhasil menambah data bank');
        } catch (Exception $e) {
            DB::rollBack();
            if ($fileName) {
                $this->deleteExistsImage($fileName, self::PATH_THUMBNAIL);
            }
            return back()->with('error', 'Gagal menambah data bank');
        }
    }

    /*
        Fungsi menampilkan form edit list bank
    */
    public function edit($id)
    {
        $data = BankList::findOrFail($id);
        return view('dashboard_admin.bank_list.edit_bank_list', compact('data'));
    }

    /*
        Fungsi menyimpan data list bank
    */
    public function update(BankListUpdateRequest $request, $id)
    {
        $fileName = null;
        $fileNameExist = null;

        DB::beginTransaction();
        try {
            $bank = BankList::findOrFail($id);
            $fileNameExist = $bank->image;

            if ($request->hasFile('image')) {
                $fileName = $this->uploadImage($request->image, self::PATH_THUMBNAIL, self::HEIGHT_THUMBNAIL);
            }

            $bank->update([
                'name' => $request->name,
                'code' => $request->code,
                'account_number' => $request->account_number,
                'account_name' => $request->account_name,
                'image' => $request->hasFile('image') ? $fileName : $fileNameExist,
            ]);

            DB::commit();

            if ($request->hasFile('image')) {
                if ($fileNameExist) {
                    $this->deleteExistsImage($fileNameExist, self::PATH_THUMBNAIL);
                }
            }

            return to_route('admin.bank_list.view')->with('success', 'Berhasil mengupdate data bank');
        } catch (Exception $e) {
            DB::rollBack();
            if ($fileNameExist) {
                $this->deleteExistsImage($fileNameExist, self::PATH_THUMBNAIL);
            }
            return back()->with('error', 'Gagal mengupdate data bank');
        }
    }

    /*
        Fungsi menghapus data list bank
    */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $bank = BankList::findOrFail($id);
            $fileName = $bank->image;
            $bank->delete();

            DB::commit();

            if ($fileName) {
                $this->deleteExistsImage($fileName, self::PATH_THUMBNAIL);
            }

            return to_route('admin.bank_list.view')->with('success', 'Berhasil menghapus data bank');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus data bank');
        }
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
