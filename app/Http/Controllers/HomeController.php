<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\LandingPageSetting;
use App\Models\Post;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        // get data landing page
        $data = LandingPageSetting::whereIn('setting_name', [
            'hero_title',
            'hero_description',
            'hero_cta_button_label',
        ])->get()->toArray();

        $dataConfig = array();
        foreach ($data as $item) {
            foreach ($item as $key => $value) {
                if (in_array($key, ['setting_name', 'setting_value'])) {
                    $dataConfig[$value] = $item['setting_value'];
                }
            }
        }
        $dataConfig = (object) $dataConfig;

        $topNews = Post::select(
            'author_id',
            'post_type',
            'title',
            'meta_title',
            'slug',
            'thumbnail',
            'body',
            'is_active'
        )
            ->where('post_type', 'post')
            ->limit(10)
            ->get();


        $topGalleries = Album::select(
            'id',
            'name',
        )
            ->limit(5)
            ->get();

        $topGalleryImages = DB::select("WITH cte AS (
                                SELECT *, ROW_NUMBER() OVER (PARTITION BY album_id ORDER BY id) rn
                                FROM album_images
                            )

                            SELECT id, album_id, image
                            FROM cte
                            WHERE rn <= 8
                            LIMIT 8;");

        $topGalleryImages = collect($topGalleryImages)->map(function($item) {
            $item->image = asset('storage/images/gallery') . '/' . $item->image;
            return $item;
        });

        return view('home', compact('dataConfig', 'topNews', 'topGalleries', 'topGalleryImages'));
    }
}
