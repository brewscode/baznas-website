<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SocialLink\SocialLinkStoreRequest;
use App\Models\SocialLink;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SocialLinkController extends Controller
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
        $data = SocialLink::select('*')
            ->get();

        return view('dashboard_admin.social_link.edit_setting', compact('data'));
    }

    /*
        Fungsi menyimpan data setting landing page
    */
    public function store(SocialLinkStoreRequest $request)
    {

        DB::beginTransaction();
        try {

            SocialLink::updateOrCreate(
                [
                    'title' => $request->title
                ],
                [
                    'url' => $request->url,
                    'icon' => $request->icon
                ]
            );;

            DB::commit();

            return to_route('admin.sociallink.edit')->with('success', 'Berhasil menyimpan url sosial media');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan url sosial media');
        }
    }

    /*
        Fungsi menyimpan data setting landing page
    */
    public function destroy($id)
    {

        DB::beginTransaction();
        try {

            SocialLink::where('id', $id)->delete();

            DB::commit();

            return to_route('admin.sociallink.edit')->with('success', 'Berhasil menghapus url sosial media');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus url sosial media');
        }
    }
}
