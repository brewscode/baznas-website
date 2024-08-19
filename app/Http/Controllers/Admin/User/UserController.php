<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\User\UserStoreRequest;
use App\Http\Requests\Admin\User\UserUpdateRequest;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:SuperAdmin|Admin']);
    }

    /*
        Fungsi menampilkan data pengguna
    */
    public function index(Request $request)
    {

        if ($request->ajax()) {
            $data = User::select('id', 'name', 'email', 'phone', 'created_at', 'updated_at')
                ->limit(100)
                ->get();

            return DataTables::of($data)
                ->addColumn('action', function ($row) {
                    $actions = '<a href="' . route('admin.user.edit', $row->id) . '" class="edit btn btn-success btn-xs"><i class="fas fa-edit"></i> Edit</a>';
                    $actions .= '<a href="javascript:deleteRow(' . $row->id . ');" class="delete btn btn-danger btn-xs ms-2"><i class="fas fa-trash-alt"></i> Delete</a>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('dashboard_admin.user.view_user');
    }

    /*
        Fungsi menampilkan form tambah pengguna
    */
    public function create()
    {
        $roles = Role::select('id', 'name')
            ->orderBy('name', 'asc')
            ->get();
        return view('dashboard_admin.user.create_user', compact('roles'));
    }

    /*
        Fungsi menyimpan data pengguna
    */
    public function store(UserStoreRequest $request)
    {
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'phone' => $request->phone,
            ]);
            $role = Role::findById($request->role);
            $user->assignRole($role);
            return to_route('admin.user.view')->with('success', 'Berhasil menambah data pengguna');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menambah data pengguna');
        }
    }

    /*
        Fungsi menampilkan form edit pengguna
    */
    public function edit($id)
    {
        $data = User::findOrFail($id);
        $data->load('roles');
        $roles = Role::select('id', 'name')
            ->orderBy('name', 'asc')
            ->get();
        $userRoles = $data->roles()->pluck('id')->toArray();
        return view('dashboard_admin.user.edit_user', compact('data', 'roles', 'userRoles'));
    }

    /*
        Fungsi menyimpan data pengguna
    */
    public function update(UserUpdateRequest $request, $id)
    {
        try {
            $user = User::findById($id);
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
            ]);
            $role = Role::findById($request->role);
            $user->syncRole($role);
            return to_route('admin.user.view')->with('success', 'Berhasil mengupdate data pengguna');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal mengupdate data pengguna');
        }
    }

    /*
        Fungsi menghapus data pengguna
    */
    public function destroy($id)
    {
        try {
            $user = User::findById($id);
            $user->delete();
            return to_route('admin.user.view')->with('success', 'Berhasil menghapus data pengguna');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menghapus data pengguna');
        }
    }
}
