<?php

namespace App\Http\Controllers\Admin\Report;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Report\ReportStoreRequest;
use App\Http\Requests\Admin\Report\ReportUpdateRequest;
use App\Models\Report;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class UploadReportController extends Controller
{
    const PATH_UPLOAD = 'public/report/';

    public function __construct()
    {
        $this->middleware(['role:SuperAdmin|Admin']);
    }

    /*
        Fungsi menampilkan data report
    */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Report::select('id', 'name', 'type', 'date', 'total_download', 'created_at', 'updated_at')
                ->limit(100)
                ->get();

            return DataTables::of($data)
                ->addColumn('action', function ($row) {
                    $actions = '<a href="' . route('admin.report.edit', $row->id) . '" class="edit btn btn-success btn-xs ms-2"><i class="fas fa-edit"></i> Edit</a>';
                    $actions .= '<a href="javascript:deleteRow(' . $row->id . ');" class="delete btn btn-danger btn-xs ms-2"><i class="fas fa-trash-alt"></i> Delete</a>';
                    return $actions;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('dashboard_admin.report.view_report');
    }

    /*
        Fungsi menampilkan form tambah report
    */
    public function create()
    {
        $types= Report::types();
        return view('dashboard_admin.report.create_report', compact('types'));
    }

    /*
        Fungsi menyimpan data report
    */
    public function store(ReportStoreRequest $request)
    {
        $fileName = null;

        DB::beginTransaction();
        try {

            if ($request->hasFile('file')) {
                $fileName = $this->uploadFile($request->file, self::PATH_UPLOAD);
            }

            $report = Report::create([
                'name' => $request->name,
                'type' => $request->type,
                'date' => $request->date,
                'url' => $fileName,
            ]);

            DB::commit();

            return to_route('admin.report.view')->with('success', 'Berhasil menambah data laporan');
        } catch (Exception $e) {
            DB::rollBack();
            if ($fileName) {
                $this->deleteExistsFile($fileName, self::PATH_UPLOAD);
            }
            return back()->with('error', 'Gagal menambah data laporan');
        }
    }

    /*
        Fungsi menampilkan form edit list report
    */
    public function edit($id)
    {
        $data = Report::findOrFail($id);
        $types= Report::types();
        return view('dashboard_admin.report.edit_report', compact('data', 'types'));
    }

    /*
        Fungsi menyimpan data list report
    */
    public function update(ReportUpdateRequest $request, $id)
    {
        $fileName = null;
        $fileNameExist = null;

        DB::beginTransaction();
        try {
            $bank = Report::findOrFail($id);
            $fileNameExist = $bank->url;

            if ($request->hasFile('file')) {
                $fileName = $this->uploadFile($request->file, self::PATH_UPLOAD);
            }

            $bank->update([
                'name' => $request->name,
                'type' => $request->type,
                'date' => $request->date,
                'url' => $request->hasFile('file') ? $fileName : $fileNameExist,
            ]);

            DB::commit();

            if ($request->hasFile('image')) {
                if ($fileNameExist) {
                    $this->deleteExistsFile($fileNameExist, self::PATH_UPLOAD);
                }
            }

            return to_route('admin.report.view')->with('success', 'Berhasil mengupdate data laporan');
        } catch (Exception $e) {
            DB::rollBack();
            if ($fileNameExist) {
                $this->deleteExistsFile($fileNameExist, self::PATH_UPLOAD);
            }
            return back()->with('error', 'Gagal mengupdate data laporan');
        }
    }

    /*
        Fungsi menghapus data list bank
    */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $report = Report::findOrFail($id);
            $fileName = $report->url;
            $report->delete();

            DB::commit();

            if ($fileName) {
                $this->deleteExistsFile($fileName, self::PATH_UPLOAD);
            }

            return to_route('admin.report.view')->with('success', 'Berhasil menghapus data laporan');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus data laporan');
        }
    }

    protected function uploadFile($file, $path)
    {
        $extension = $file->extension();
        $fileName = 'report-' . time() . str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT) . '.' . $extension;
        Storage::putFileAs($path, $file, $fileName);

        return $fileName;
    }

    protected function deleteExistsFile($fileName, $path)
    {
        $file = $path . $fileName;
        if (Storage::exists($file)) {
            Storage::delete($file);
        }
    }
}
