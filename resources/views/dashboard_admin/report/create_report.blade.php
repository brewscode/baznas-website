@extends('layouts.layout_dashboard')

@section('title', 'Tambah Laporan')

@section('content')
<div class="row mt-4 min-vh-100">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header pb-0">
                <div class="d-flex align-items-center">
                    <p class="mb-0">Form Laporan</p>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm ms-auto">Kembali</a>
                    <button type="button" onclick="document.getElementById('form-create').submit();" class="btn btn-primary btn-sm ms-2">Simpan</button>
                </div>
            </div>
            <div class="card-body">
                <form id="form-create" action="{{ route('admin.report.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <p class="text-xs text-secondary fst-italic">Inputan yang ditandai dengan tanda bintang (*) wajib diisi.</p>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name" class="form-control-label">Nama Laporan <span>*</span></label>
                                <input class="form-control" type="text" id="name" name="name" placeholder="Nama Laporan" >
                                @error('name')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="type" class="form-control-label">Jenis Laporan <span>*</span></label>
                                <select class="form-control" id="type" name="type" >
                                    <option value="">Pilih</option>
                                    @foreach ($types as $key => $item)
                                        <option value="{{ $key }}">{{ $item }}</option>
                                    @endforeach
                                </select>
                                @error('type')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="date" class="form-control-label">Tanggal Laporan <span>*</span></label>
                                <input class="form-control" type="date" id="date" name="date" placeholder="Tanggal" >
                                @error('date')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="file" class="form-control-label">File Laporan</label>
                                <input class="form-control" type="file" id="file" name="file">
                                @error('file')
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
