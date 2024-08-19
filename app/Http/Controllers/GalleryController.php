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
        $album = Album::findOrFail($albumId);
        $galleries = AlbumImage::where('album_id', $albumId)->paginate(11);
        $galleries->getCollection()->transform(function ($item) {
            $item->image = asset('storage/images/gallery') . '/' . $item->image;
            return $item;
        });

        //store visit()
        visitor()->visit(); 

        return view('view_album_photo_list', compact('album','galleries'));
    }
}
