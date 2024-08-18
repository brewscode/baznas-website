@extends('layouts.layout_post')

@section('title', 'Berita')

@section('content')
<h1 class="text-xl lg:text-3xl text-hitambaznas font-semibold mb-6">Berita</h1>
<div class="w-full flex">

    <div class="w-2/3">
        @foreach ($posts as $item)
        <div class="w-full flex bg-white border border-gray-100 box-border rounded-xl shadow-xl mb-6 transition-all duration-300">
            <div class="flex items-center justify-center w-1/2 h-60 rounded-l-xl bg-gray-200 overflow-hidden">
                <img src="{{ asset('storage/images/thumbnail/' . $item->thumbnail) }}" alt="Artikel {{ $item->title }}" width="100%" height="100%" class="object-cover object-center h-60 w-full" draggable="false">
            </div>
            <div class="w-full flex flex-col px-6 py-6">
                <a href="{{ route('post.show', $item->slug) }}">
                    <h5 class="text-sm lg:text-base text-hitambaznas hover:text-hijaubaznas font-semibold transition-all duration-300">{{ \Illuminate\Support\Str::limit($item->title, 65, $end='...') }}</h5>
                </a>
                <div class="text-xs lg:text-sm text-hitambaznas font-light mt-2">
                    {!! \Illuminate\Support\Str::limit(strip_tags($item->body), 120, $end='...') !!}
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <!-- Post List -->

    <div class="w-1/3">

    </div>
    <!-- Sidemenu -->
</div>

@endsection