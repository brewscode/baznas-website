@extends('layouts.layout_dashboard')

@section('title', 'Edit Kategori')

@section('content')
<div class="row mt-4 min-vh-100">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header pb-0">
                <div class="d-flex align-items-center">
                    <p class="mb-0">Form Kategori</p>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm ms-auto">Kembali</a>
                    <button type="button" onclick="document.getElementById('form-create').submit();" class="btn btn-primary btn-sm ms-2">Simpan</button>
                </div>
            </div>
            <div class="card-body">
                <form id="form-create" action="{{ route('admin.category.update', $data->id) }}" method="post">
                    @csrf
                    @method('put')
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="title" class="form-control-label">Judul Kategori</label>
                                <input class="form-control" type="text" id="title" name="title" placeholder="Judul" value="{{ $data->title }}">
                                @error('title')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="meta_title" class="form-control-label">Meta Judul</label>
                                <input class="form-control" type="text" id="meta_title" name="meta_title" placeholder="Meta Judul" value="{{ $data->meta_title }}">
                                @error('meta_title')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="is_active" class="form-control-label">Aktif</label>
                                <div class="form-check form-switch">
                                    <input name="is_active" value="1" class="form-check-input" type="checkbox" id="is_active" @if ($data->is_active)
                                        checked
                                    @endif>
                                    <label class="form-check-label" for="is_active">Ya</label>
                                </div>
                                @error('is_active')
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