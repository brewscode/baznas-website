<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\AlbumImage;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    // Menampilkan semua berita
    public function index(Request $request)
    {
        $albums = Album::select(
            'id',
            'name',
            'cover_image',
        )
            ->paginate(10);

        return view('view_album_list', compact('albums'));
    }

    // Menampilkan semua foto berdasarkan album
    public function show($albumId)
    {
        $galleries = AlbumImage::where('album_id', $albumId)->paginate(11);
        $galleries->getCollection()->transform(function ($item) {
            $item->image = asset('storage/images/gallery') . '/' . $item->image;
            return $item;
        });

        // create masonry 
        // $masonryImages = [];
        // $counter1 = 0;
        // $counter2 = 0;

        // foreach ($galleries->getCollection() as $key => $value) {
        //     if (($key > 0 && (($key) % 3) == 0) || ($key == 0)) {
        //         if ($key > 0) {
        //             $counter1++;
        //         }
        //         $counter2 = 0;
        //         $masonryImages[$counter1] = [];
        //     }
        //     $masonryImages[$counter1][$counter2] = $value;
        //     $counter2++;
        // }

        return view('view_album_photo_list', compact('galleries'));
    }
}
