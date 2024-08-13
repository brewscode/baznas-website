@extends('layouts.layout_dashboard')

@section('title', 'Edit Menu ')

@section('content')
<div class="row mt-4 min-vh-100">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header pb-0">
                <div class="d-flex align-items-center">
                    <p class="mb-0">Form Menu</p>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm ms-auto">Kembali</a>
                    <button type="button" onclick="document.getElementById('form-edit').submit();" class="btn btn-primary btn-sm ms-2">Simpan</button>
                </div>
            </div>
            <div class="card-body">
                <form id="form-edit" action="{{ route('admin.menu.update', $data->id) }}" method="post">
                    @csrf
                    @method('put')
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="label" class="form-control-label">Label Menu</label>
                                <input class="form-control" type="text" id="label" name="label" placeholder="Label" value="{{ $data->label }}">
                                @error('label')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="url" class="form-control-label">Url Menu</label>
                                <input class="form-control" type="text" id="url" name="url" placeholder="Url" value="{{ $data->url }}">
                                @error('url')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="parent_id" class="form-control-label">Induk Menu</label>
                                <select class="form-control"  id="parent_id" name="parent_id">
                                    <option value="">Pilih</option>
                                    @foreach ($listMenus as $item)
                                    <option value="{{ $item->id }}" @if ($data->parent_id == $item->id)
                                        selected
                                    @endif>{{ $item->label }}</option>
                                    @endforeach
                                </select>
                                @error('parent_id')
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
