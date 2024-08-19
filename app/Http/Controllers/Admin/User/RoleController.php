<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Role\RoleStoreRequest;
use App\Http\Requests\Admin\Role\RoleUpdateRequest;
use Exception;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:SuperAdmin']);
    }
    
    /*
        Fungsi menampilkan data role
    */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Role::select('id', 'name as role_name', 'created_at', 'updated_at')
                ->limit(100)
                ->get();

            return DataTables::of($data)
                ->addColumn('action', function ($row) {
                    $actions = '<a href="' . route('admin.role.edit', $row->id) . '" class="edit btn btn-success btn-xs"><i class="fas fa-edit"></i> Edit</a>';
                $actions .= '<a href="javascript:deleteRow(' . $row->id . ');" class="delete btn btn-danger btn-xs ms-2"><i class="fas fa-trash-alt"></i> Delete</a>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('dashboard_admin.role.view_role');
    }

    /*
        Fungsi menampilkan form tambah role
    */
    public function create()
    {
        return view('dashboard_admin.role.create_role');
    }

    /*
        Fungsi menyimpan data role
    */
    public function store(RoleStoreRequest $request)
    {
        try {
            Role::create([
                'name' => $request->name
            ]);
            return to_route('admin.role.view')->with('success', 'Berhasil menambah data role');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menambah data role');
        }
    }

    /*
        Fungsi menampilkan form edit role
    */
    public function edit($id)
    {
        $data = Role::findById($id);
        return view('dashboard_admin.role.edit_role', compact('data'));
    }

    /*
        Fungsi menyimpan data role
    */
    public function update(RoleUpdateRequest $request, $id)
    {
        try {
            $role = Role::findById($id);
            $role->update([
                'name' => $request->name
            ]);
            return to_route('admin.role.view')->with('success', 'Berhasil mengupdate data role');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal mengupdate data role');
        }
    }

    /*
        Fungsi menghapus data role
    */
    public function destroy($id)
    {
        try {
            $role = Role::findById($id);
            $role->delete();
            return to_route('admin.role.view')->with('success', 'Berhasil menghapus data role');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menghapus data role');
        }
    }
}
