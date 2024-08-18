@extends('layouts.layout_dashboard')

@section('title', 'Tambah Album Foto')

@section('content')
<div x-data="post" class="row mt-4 min-vh-100">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header pb-0">
                <div class="d-flex align-items-center">
                    <p class="mb-0">Form Album Foto</p>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm ms-auto">Kembali</a>
                    <button type="button" onclick="document.getElementById('form-create').submit();" class="btn btn-primary btn-sm ms-2">Simpan</button>
                </div>
            </div>
            <div class="card-body">
                <form id="form-create" action="{{ route('admin.album.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <p class="text-xs text-secondary fst-italic">Inputan yang ditandai dengan tanda bintang (*) wajib diisi.</p>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name" class="form-control-label">Nama Album <span>*</span></label>
                                <input class="form-control" type="text" id="name" name="name" placeholder="Nama" >
                                @error('name')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                                <input type="hidden" name="slug" x-show="slug" class="text-secondary text-xs mt-4" x-model="slug">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="cover_image" class="form-control-label">Gambar Thumbnail</label>
                                <input class="form-control" type="file" id="cover_image" name="cover_image">
                                @error('cover_image')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
