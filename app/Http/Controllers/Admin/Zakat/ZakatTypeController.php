<?php

namespace App\Http\Controllers\Admin\Zakat;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Zakat\ZakatStoreRequest;
use App\Models\ZakatType;
use Exception;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ZakatTypeController extends Controller
{

    public function __construct()
    {
        $this->middleware(['role:SuperAdmin|Admin']);
    }

    /*
        Fungsi menampilkan data jenis zakat
    */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = ZakatType::with(['parent'])->select('id', 'name', 'parent_id', 'created_at', 'updated_at')
                ->limit(100)
                ->get();

            return DataTables::of($data)
                ->addColumn('action', function ($row) {
                    $actions = '<a href="' . route('admin.zakat_type.edit', $row->id) . '" class="edit btn btn-success btn-xs"><i class="fas fa-edit"></i> Edit</a>';
                    $actions .= '<a href="javascript:deleteRow(' . $row->id . ');" class="delete btn btn-danger btn-xs ms-2"><i class="fas fa-trash-alt"></i> Delete</a>';
                    return $actions;
                })
                ->addColumn('parent', function ($row) {
                    return $row->parent_id ? $row->parent->name : '-';
                })
                ->rawColumns(['action', 'parent'])
                ->make(true);
        }

        return view('dashboard_admin.zakat_type.view_zakat_type');
    }

    /*
        Fungsi menampilkan form tambah jenis zakat
    */
    public function create()
    {
        $listZakatTypes = ZakatType::select('id', 'name')
            ->get();
        return view('dashboard_admin.zakat_type.create_zakat_type', compact('listZakatTypes'));
    }

    /*
        Fungsi menyimpan data jenis zakat
    */
    public function store(ZakatStoreRequest $request)
    {
        try {
            ZakatType::create($request->validated());
            return to_route('admin.zakat_type.view')->with('success', 'Berhasil menambah data jenis zakat');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menambah data jenis zakat' . $e->getMessage());
        }
    }

    /*
        Fungsi menampilkan form edit jenis zakat
    */
    public function edit($id)
    {
        $data = ZakatType::findOrFail($id);
        $listZakatTypes = ZakatType::select('id', 'name')
            ->where('id', '<>', $id)
            ->get();
        return view('dashboard_admin.zakat_type.edit_zakat_type', compact('data', 'listZakatTypes'));
    }

    /*
        Fungsi menyimpan data jenis zakat
    */
    public function update(ZakatStoreRequest $request, $id)
    {
        try {
            $data = ZakatType::findOrFail($id);
            $data->update($request->validated());
            return to_route('admin.zakat_type.view')->with('success', 'Berhasil mengupdate data jenis zakat');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal mengupdate data jenis zakat');
        }
    }

    /*
        Fungsi menghapus data jenis zakat
    */
    public function destroy($id)
    {
        try {
            $data = ZakatType::findOrFail($id);
            $data->delete();
            return to_route('admin.zakat_type.view')->with('success', 'Berhasil menghapus data jenis zakat');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menghapus data jenis zakat');
        }
    }
}
