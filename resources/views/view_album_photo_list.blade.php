@extends('layouts.layout_page')

@section('title', 'Galeri Foto')

@push('styles')
<style>
    .lightbox {
        position: fixed;
        inset: 0;
        height: 100vh;
        width: 100vw;
        background-color: rgba(0, 0, 0, 0.8);
        z-index: 999;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .lightbox-container {
        height: calc(100vh - 100px);
        width: calc(100vw - 100px);
        display: flex;
        justify-content: center;
        align-items: center;
    }
</style>
@endpush

@section('content')
<div class="w-full flex flex-col">
    <h1 class="text-xl lg:text-3xl text-hitambaznas font-semibold mb-6">Galeri Foto {{ $album->name }}</h1>
    <div x-cloak class="lightbox" x-data="{lightboxOpen: false, imgSrc: ''}" x-show="lightboxOpen" x-transition
        @lightbox.window="lightboxOpen = true; imgSrc = $event.detail; console.log($event.detail)">
        <div class="lightbox-container relative">
            <button x-on:click="lightboxOpen = false" class="absolute top-0 right-0 text-white bg-black/25 rounded-full h-8 w-8 flex items-center justify-center"><i class="fas fa-times"></i></button>
            <img :src="imgSrc" @click.away="lightboxOpen = false" class="w-full" style="height:inherit; object-fit: cover">
        </div>
    </div>


    <div x-data="{ 
            albumsColumn1: [],
            albumsColumn2: [],
            albumsColumn3: [],
            init() {
              let albums = JSON.parse('{{ json_encode($galleries->getCollection()) }}');
              this.albumsColumn1 = albums.filter((_, index) => index % 3 === 0);
              this.albumsColumn2 = albums.filter((_, index) => index % 3 === 1);
              this.albumsColumn3 = albums.filter((_, index) => index % 3 === 2);
            },
    }" class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="grid gap-4">
            <template x-for="itemImage in albumsColumn1">
                <div x-on:click="$dispatch('lightbox', itemImage.image)">
                    <img class="h-full max-w-full rounded-lg object-cover" :src="itemImage.image" alt="" height="100%">
                </div>
            </template>
        </div>
        <div class="grid gap-4">
            <template x-for="itemImage in albumsColumn2">
                <div x-on:click="$dispatch('lightbox', itemImage.image)">
                    <img class="h-full max-w-full rounded-lg object-cover" :src="itemImage.image" alt="" height="100%">
                </div>
            </template>
        </div>
        <div class="grid gap-4">
            <template x-for="itemImage in albumsColumn3">
                <div x-on:click="$dispatch('lightbox', itemImage.image)">
                    <img class="h-full max-w-full rounded-lg object-cover" :src="itemImage.image" alt="" height="100%">
                </div>
            </template>
        </div>
    </div>

    <div class="mt-10">
        {{ $galleries->links('pagination::baznas') }}
    </div>
</div>

@endsection