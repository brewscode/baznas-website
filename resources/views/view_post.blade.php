@extends('layouts.layout_post')

@section('title',  $post->title)

@section('content')
<h1 class="text-xl lg:text-3xl text-hitambaznas font-semibold mb-6">{{ $post->meta_title }}</h1>
<div class="flex items-center gap-4 border-t border-gray-200 mb-4 lg:mb-10 pt-2 pb-2 lg:pb-4">
    <div class="flex items-center gap-2 text-gray-500">
        <i class="fas fa-user"></i>
        <span class="text-xs lg:text-sm font-normal">{{ $post->author->name }}</span>
    </div>
    <div class="flex items-center gap-2 text-gray-500">
        /
    </div>
    <div class="flex items-center gap-2 text-gray-500">
        <i class="fas fa-calendar-alt"></i>
        <span class="text-xs lg:text-sm font-normal">{{ namaHari($post->created_at->format('D')) . ', ' . $post->created_at->format('d/m/Y') }}</span>
    </div>
</div>
<img src="{{ asset('storage/images/thumbnail/'. $post->thumbnail) }}" alt="Gambar Thumbnail" width="100%" height="100%" class="w-full h-60 lg:h-96 object-cover mb-6">
<div class="text-sm lg:text-base text-hitambaznas font-light mb-10">
    {!! $post->body !!}
</div>
@endsection