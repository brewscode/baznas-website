<?php

namespace App\Http\Controllers;

use App\Http\Requests\ZakatPayment\ZakatPaymentStoreRequest;
use App\Models\BankList;
use App\Models\ZakatPayment;
use App\Models\ZakatType;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BayarZakatController extends Controller
{
    const PATH_UPLOAD = 'public/proof/payment/';
    /*
        Fungsi menampilkan form pembayaran zakat
    */
    public function index(Request $request)
    {
        $personTitles = ZakatPayment::personTitles();
        $bankLists = BankList::select('*')->get();
        $zakatTypes = ZakatType::with('children')
            ->select('*')
            ->whereNull('parent_id')
            ->get();

        $dataBank = BankList::select('name', 'account_name', 'account_number', 'image')
            ->get();
        
        return view('view_zakat_payment', compact('personTitles', 'bankLists', 'zakatTypes', 'dataBank'));
    }

    /*
        Fungsi menyimpan data pembayaran zakat
    */
    public function store(ZakatPaymentStoreRequest $request)
    {
        $fileName = null;

        DB::beginTransaction();
        try {

            if ($request->hasFile('proof')) {
                $fileName = $this->uploadFile($request->proof, self::PATH_UPLOAD);
            }

            $payment = ZakatPayment::create([
                'zakat_type_id' => $request->zakat_type_id,
                'person_title' => $request->person_title,
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'amount' => $request->amount,
                'bank_id' => $request->bank_id,
                'proof' => $fileName,
                'status' => 'pending',
            ]);

            DB::commit();

            return to_route('zakat_payment.index')->with('success', 'Konfirmasi pembayaran zakat berhasil');
        } catch (Exception $e) {
            DB::rollBack();
            if ($fileName) {
                $this->deleteExistsFile($fileName, self::PATH_UPLOAD);
            }
            return back()->with('error', 'Konfirmasi pembayaran zakat gagal. Silakan ulangi lagi');
        }
    }

    protected function uploadFile($file, $path)
    {
        $extension = $file->extension();
        $fileName = 'payment-proof-' . time() . str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT) . '.' . $extension;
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
