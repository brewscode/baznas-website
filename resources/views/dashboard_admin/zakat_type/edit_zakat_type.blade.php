@extends('layouts.layout_dashboard')

@section('title', 'Edit Jenis Zakat ')

@section('content')
<div class="row mt-4 min-vh-100">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header pb-0">
                <div class="d-flex align-items-center">
                    <p class="mb-0">Form Jenis Zakat</p>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm ms-auto">Kembali</a>
                    <button type="button" onclick="document.getElementById('form-edit').submit();" class="btn btn-primary btn-sm ms-2">Simpan</button>
                </div>
            </div>
            <div class="card-body">
                <form id="form-edit" action="{{ route('admin.zakat_type.update', $data->id) }}" method="post">
                    @csrf
                    @method('put')
                    <div class="row">
                    <div class="col-md-12">
                            <div class="form-group">
                                <label for="name" class="form-control-label">Nama Jenis Zakat</label>
                                <input class="form-control" type="text" id="name" name="name" placeholder="Nama " value="{{ $data->name }}">
                                @error('name')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="parent_id" class="form-control-label">Induk Menu</label>
                                <select class="form-control"  id="parent_id" name="parent_id">
                                    <option value="">Pilih</option>
                                    @foreach ($listZakatTypes as $item)
                                    <option value="{{ $item->id }}" @if ($data->parent_id == $item->id)
                                        selected
                                    @endif>{{ $item->name }}</option>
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
