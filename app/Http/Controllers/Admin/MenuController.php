<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Menu\MenuStoreRequest;
use App\Models\MenuItem;
use App\Models\Post;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\Facades\DataTables;

class MenuController extends Controller
{

    public function __construct()
    {
        $this->middleware(['role:SuperAdmin|Admin']);
    }

    /*
        Fungsi menampilkan data menu
    */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = MenuItem::with(['parent:id,label,parent_id'])
                ->select('id', 'label', 'url', 'parent_id', 'order', 'created_at', 'updated_at')
                ->limit(100)
                ->get();

            return DataTables::of($data)
                ->addColumn('action', function ($row) {
                    $actions = '<a href="' . route('admin.menu.edit', $row->id) . '" class="edit btn btn-success btn-xs"><i class="fas fa-edit"></i> Edit</a>';
                    $actions .= '<a href="javascript:deleteRow(' . $row->id . ');" class="delete btn btn-danger btn-xs ms-2"><i class="fas fa-trash-alt"></i> Delete</a>';
                    return $actions;
                })
                ->addColumn('parent_menu', function ($row) {
                    return $row->parent_id ? $row->parent->label : '';
                })
                ->rawColumns(['action', 'parent_menu'])
                ->make(true);
        }

        return view('dashboard_admin.menu.view_menu');
    }

    /*
        Fungsi menampilkan form tambah menu
    */
    public function create()
    {
        $listMenus = MenuItem::select('id', 'label')
            ->whereNull('parent_id')
            ->get();
        return view('dashboard_admin.menu.create_menu', compact('listMenus'));
    }

    /*
        Fungsi menyimpan data menu
    */
    public function store(MenuStoreRequest $request)
    {
        DB::beginTransaction();
        try {

            $order = 0;

            if ($request->parent_id) {
                $order = MenuItem::where('parent_id', $request->parent_id)->count();
            } else {
                $order = MenuItem::count();
            }

            $menu = MenuItem::create([
                'label' => $request->label,
                'url' => $request->url,
                'parent_id' => $request->parent_id,
                'order' => $order,
            ]);

            DB::commit();

            return to_route('admin.menu.view')->with('success', 'Berhasil menambah data menu');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menambah data menu');
        }
    }

    /*
        Fungsi menampilkan form edit menu
    */
    public function edit($id)
    {
        $data = MenuItem::findOrFail($id);
        $listMenus = MenuItem::select('id', 'label')
            ->whereNull('parent_id')
            ->where('id', '<>', $id)
            ->get();
        return view('dashboard_admin.menu.edit_menu', compact('data', 'listMenus'));
    }

    /*
        Fungsi menyimpan data menu
    */
    public function update(MenuStoreRequest $request, $id)
    {

        DB::beginTransaction();
        try {
            $menu = MenuItem::findOrFail($id);
            if (!$menu->parent_id && $request->parent_id !== $menu->parent_id) {
                return to_route('admin.menu.view')->with('error', 'Menu ini mempunyai sub menu, silakan ubah submenu ke menu lain dahulu!');
            }
            $order = 0;

            if ($request->parent_id) {
                $order = MenuItem::where('id', '<>', $id)->where('parent_id', $request->parent_id)->count();
            } else {
                $order = MenuItem::where('id', '<>', $id)->count();
            }

            $menu->update([
                'label' => $request->label,
                'url' => $request->url,
                'parent_id' => $request->parent_id,
                'order' => $order,
            ]);

            DB::commit();

            return to_route('admin.menu.view')->with('success', 'Berhasil mengupdate data menu');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengupdate data menu');
        }
    }

    /*
        Fungsi menghapus data menu
    */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $menu = MenuItem::findOrFail($id);
            $menu->delete();

            DB::commit();
            return to_route('admin.menu.view')->with('success', 'Berhasil menghapus data menu');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus data menu');
        }
    }
}
