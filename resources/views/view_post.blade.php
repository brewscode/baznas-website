@extends('layouts.layout_post')

@section('title', $post->title)

@section('content')
<div class="w-full flex flex-col lg:flex-row">
    <div class="w-full lg:w-2/3">
        <h1 class="text-xl lg:text-3xl text-hitambaznas font-semibold mb-6">{{ $post->meta_title }}</h1>
        <div class="flex items-center gap-4 border-t border-gray-200 mb-4 lg:mb-10 pt-2 pb-2 lg:pb-4">
            <div class="flex items-center gap-2 text-gray-500">
                <i class="fas fa-user"></i>
                <span class="text-xs lg:text-sm font-normal">{{ $post->author->name }}</span>
            </div>
            <div class="flex items-center gap-2 text-gray-500">
                |
            </div>
            <div class="flex items-center gap-2 text-gray-500">
                <i class="fas fa-calendar-alt"></i>
                <span class="text-xs lg:text-sm font-normal">{{ namaHari($post->created_at->format('D')) . ', ' . $post->created_at->format('d/m/Y H:i:s') }}</span>
            </div>
            <div class="flex items-center gap-2 text-gray-500">
                |
            </div>
            <div class="flex items-center gap-2 text-gray-500">
                <i class="fas fa-eye"></i>
                <span class="text-xs lg:text-sm font-normal">{{ $post->visit_count_total . 'x' }}</span>
            </div>
        </div>
        <img src="{{ asset('storage/images/thumbnail/'. $post->thumbnail) }}" alt="Gambar Thumbnail" width="100%" height="100%" class="w-full h-60 lg:h-96 object-cover mb-6">
        <div class="text-sm lg:text-base text-hitambaznas font-light mb-10">
            {!! $post->body !!}
        </div>

        <div class="mt-10">
            <p class="text-sm lg:text-base text-hitambaznas font-normal mb-2">Tags:</p>
            @foreach ($post->tags as $item)
            <span class="bg-gray-100 text-gray-800 text-sm font-normal me-2 px-2.5 py-1.5 rounded">{{ $item->title }}</span>
            @endforeach
        </div>
    </div>
    <!-- Content -->

    <div class="w-full order-first lg:w-1/3 lg:order-last mb-6 lg:mb-0">
        <form action="{{ route('post.index') }}" class="lg:pl-14 mx-auto">
            <label for="default-search" class="mb-2 text-sm lg:text-base font-medium text-hitambaznas sr-only">Search</label>
            <div class="relative">
                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                    </svg>
                </div>
                <input type="search" id="default-search" name="keyword" class="block w-full p-4 ps-10 text-sm lg:text-base text-hitambaznas border border-gray-300 rounded-lg bg-gray-50 focus:ring-hitambaznas focus:border-hitambaznas focus:outline-none" placeholder="Search..." required />
                <button type="submit" class="text-white absolute end-2.5 bottom-2.5 bg-hijaubaznas hover:bg-hitambaznas focus:ring-4 focus:outline-none focus:ring-hitambaznas font-medium rounded-lg text-sm lg:text-base px-4 py-2 transition-all duration-300">Search</button>
            </div>
        </form>

        <div class="lg:pl-14 mx-auto mb-4 mt-6">
            <h5 class="block mb-2 text-sm lg:text-base font-medium text-hitambaznas">Kategori Berita</h5>
            <ul class="hidden lg:block space-y-1 text-gray-500 text-sm lg:text-base font-normal list-disc list-inside">
                @foreach ($categories as $item)
                <li>
                    <a href="{{ route('post.show_category', $item->slug) }}" class="text-gray-500 hover:text-hijaubaznas">
                        {{ $item->title }}
                    </a>
                </li>
                @endforeach
            </ul>
            <div class="lg:hidden">
                @foreach ($categories as $item)
                <span class="bg-gray-100 text-gray-800 text-sm font-normal me-2 px-2.5 py-1.5 rounded">
                    <a href="{{ route('post.show_category', $item->slug) }}">
                        {{ $item->title }}
                    </a>
                </span>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Sidemenu -->
</div>

@endsection