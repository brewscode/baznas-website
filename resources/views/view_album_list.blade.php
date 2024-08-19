@extends('layouts.layout_page')

@section('title', 'Galeri')

@section('content')
<div class="w-full flex flex-col">
    <h1 class="text-xl lg:text-3xl text-hitambaznas font-semibold mb-6">Galeri</h1>
    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($albums as $item)
        <div class="relative flex flex-col bg-white border border-gray-100 box-border rounded-xl shadow-lg hover:shadow-2xl mb-8 p-4 transition-all duration-300">
            <div class="flex-1 flex items-center justify-center w-full h-full rounded-xl bg-gray-200 overflow-hidden">
                <img src="{{ asset('storage/images/gallery/thumbnail/' . $item->cover_image) }}" alt="Thumbnail {{ $item->name }}" width="100%" height="100%" class="object-cover object-center h-60 w-full" draggable="false">
            </div>
            <div class=" w-full flex flex-col mt-4">
                <a href="{{ route('gallery.show', $item->id) }}">
                    <h5 class="text-sm lg:text-base text-hitambaznas text-center hover:text-hijaubaznas font-semibold transition-all duration-300">{{ \Illuminate\Support\Str::limit($item->name, 30, $end='...') }}</h5>
                </a>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-10">
        {{ $albums->links('pagination::baznas') }}
    </div>
</div>

@endsection