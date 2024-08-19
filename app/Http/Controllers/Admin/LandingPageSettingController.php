<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LandingPage\LPSettingStoreRequest;
use App\Models\LandingPageSetting;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LandingPageSettingController extends Controller
{

    public function __construct()
    {
        $this->middleware(['role:SuperAdmin|Admin']);
    }
    
    /*
        Fungsi menampilkan form setting landing page
    */
    public function edit()
    {
        $dataSetting = DB::table('landing_page_settings')
            ->whereIn('setting_name', [
                'hero_title',
                'hero_description',
                'hero_cta_button_label',
                'office_address',
                'office_email',
                'office_phone',
            ])
            ->get()
            ->toArray();

        $data = array();
        foreach ($dataSetting as $item) {
            foreach ($item as $key => $value) {
                if (in_array($key, ['setting_name', 'setting_value'])) {
                    $data[$value] = $item->setting_value;
                }
            }
        }
        $data =  (object) $data;

        return view('dashboard_admin.landing_page_setting.edit_setting', compact('data'));
    }

    /*
        Fungsi menyimpan data setting landing page
    */
    public function store(LPSettingStoreRequest $request)
    {

        DB::beginTransaction();
        try {

            foreach ($request->validated() as $key => $value) {
                LandingPageSetting::updateOrCreate(
                    ['setting_name' => $key],
                    ['setting_value' => $value]
                );
            }

            DB::commit();

            return to_route('admin.landingpage.edit')->with('success', 'Berhasil mengupdate pengaturan landing page');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengupdate pengaturan landing page');
        }
    }
}
