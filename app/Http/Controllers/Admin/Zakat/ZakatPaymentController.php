<?php

namespace App\Http\Controllers\Admin\Zakat;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ZakatPayment\CancelPaymentRequest;
use App\Models\ZakatPayment;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class ZakatPaymentController extends Controller
{
    const PATH_UPLOAD = 'public/proof/payment/';
    /*
        Fungsi menampilkan data pembayaran zakat
    */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = ZakatPayment::with(['zakatTypes', 'bank'])
                ->select(
                    'id',
                    'zakat_type_id',
                    'person_title',
                    'name',
                    'email',
                    'phone',
                    'amount',
                    'bank_id',
                    'proof',
                    'status',
                    'created_at',
                    'updated_at'
                )
                ->limit(100)
                ->get();

            return DataTables::of($data)
                ->addColumn('action', function ($row) {
                    $actions = '<a href="' . route('admin.zakat_payment.edit', $row->id) . '" class="edit btn btn-success btn-xs ms-2"><i class="fas fa-edit"></i> Edit</a>';
                    $actions .= '<a href="javascript:deleteRow(' . $row->id . ');" class="delete btn btn-danger btn-xs ms-2"><i class="fas fa-trash-alt"></i> Delete</a>';
                    return $actions;
                })
                ->addColumn('zakat_type', function ($row) {
                    return $row->zakatTypes->name;
                })
                ->addColumn('bank', function ($row) {
                    return $row->bank->name;
                })
                ->addColumn('donatur', function ($row) {
                    return $row->name;
                })
                ->addColumn('date', function ($row) {
                    return $row->created_at->format('d-M-Y');
                })
                ->addColumn('amount', function ($row) {
                    return number_format($row->amount, '0', ',', '.');
                })
                ->rawColumns(['action', 'zakat_type', 'bank', 'donatur', 'date', 'amount'])
                ->make(true);
        }

        return view('dashboard_admin.zakat_payment.view_zakat_payment');
    }

    /*
        Fungsi menampilkan form edit pembayaran zakat
    */
    public function edit($id)
    {
        $data = ZakatPayment::findOrFail($id);
        $data->load([
            'zakatTypes',
            'bank',
        ]);
        return view('dashboard_admin.zakat_payment.edit_zakat_payment', compact('data'));
    }

    /*
        Fungsi konfirmasi status pembayaran zakat
    */
    public function confirm($id)
    {
        DB::beginTransaction();
        try {
            $payment = ZakatPayment::findOrFail($id);

            $payment->update([
                'status' => 'completed',
            ]);

            DB::commit();

            return to_route('admin.zakat_payment.edit', $id)->with('success', 'Berhasil konfirmasi pembayaran zakat');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal konfirmasi pembayaran zakat');
        }
    }

    /*
        Fungsi membatalkan status pembayaran zakat
    */
    public function cancel(CancelPaymentRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $payment = ZakatPayment::findOrFail($id);

            $payment->update([
                'remarks' => $request->remarks,
                'status' => 'canceled',
            ]);

            DB::commit();

            return to_route('admin.zakat_payment.edit', $id)->with('success', 'Berhasil membatalkan pembayaran zakat');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membatalkan pembayaran zakat');
        }
    }

    /*
        Fungsi menghapus data list bank
    */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $payment = ZakatPayment::findOrFail($id);
            $fileName = $payment->proof;
            $payment->delete();

            DB::commit();

            if ($fileName) {
                $this->deleteExistsFile($fileName, self::PATH_UPLOAD);
            }

            return to_route('admin.zakat_payment.view')->with('success', 'Berhasil menghapus data pembayaran zakat');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus data pembayaran zakat');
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
