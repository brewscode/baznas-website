<?php

namespace App\Http\Controllers\Admin\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Category\CategoryStoreRequest;
use App\Models\Category;
use Exception;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:SuperAdmin|Admin|Writer']);
    }

    /*
        Fungsi menampilkan data kategori
    */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Category::select('id', 'title', 'meta_title', 'slug', 'is_active', 'created_at', 'updated_at')
                ->limit(100)
                ->get();

            return DataTables::of($data)
                ->addColumn('action', function ($row) {
                    $actions = '<a href="' . route('admin.category.edit', $row->id) . '" class="edit btn btn-success btn-xs"><i class="fas fa-edit"></i> Edit</a>';
                    $actions .= '<a href="javascript:deleteRow(' . $row->id . ');" class="delete btn btn-danger btn-xs ms-2"><i class="fas fa-trash-alt"></i> Delete</a>';
                    return $actions;
                })
                ->editColumn('is_active', function ($row) {
                    return '<span class="badge badge-sm bg-' . ($row->is_active ? 'success' : 'danger') . '">' . ($row->is_active ? 'Aktif' : 'Non Aktif') . '</span>'; 
                })
                ->rawColumns(['action', 'is_active'])
                ->make(true);
        }

        return view('dashboard_admin.category.view_category');
    }

    /*
        Fungsi menampilkan form tambah kategori
    */
    public function create()
    {
        return view('dashboard_admin.category.create_category');
    }

    /*
        Fungsi menyimpan data kategori
    */
    public function store(CategoryStoreRequest $request)
    {
        try {
            Category::create([
                'title' => $request->title,
                'meta_title' => $request->meta_title,
                'slug' => Str::slug($request->title),
                'is_active' => $request->is_active,
            ]);
            return to_route('admin.category.view')->with('success', 'Berhasil menambah data kategori');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menambah data kategori');
        }
    }

    /*
        Fungsi menampilkan form edit kategori
    */
    public function edit($id)
    {
        $data = Category::findOrFail($id);
        return view('dashboard_admin.category.edit_category', compact('data'));
    }

    /*
        Fungsi menyimpan data kategori
    */
    public function update(CategoryStoreRequest $request, $id)
    {
        try {
            $category = Category::findOrFail($id);
            $category->update([
                'title' => $request->title,
                'meta_title' => $request->meta_title,
                'is_active' => $request->is_active,
            ]);
            return to_route('admin.category.view')->with('success', 'Berhasil mengupdate data kategori');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal mengupdate data kategori');
        }
    }

    /*
        Fungsi menghapus data kategori
    */
    public function destroy($id)
    {
        try {
            $category = Category::findOrFail($id);
            $category->delete();
            return to_route('admin.category.view')->with('success', 'Berhasil menghapus data kategori');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menghapus data kategori');
        }
    }
}
