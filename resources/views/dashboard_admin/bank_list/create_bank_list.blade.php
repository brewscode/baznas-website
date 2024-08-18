@extends('layouts.layout_dashboard')

@section('title', 'Tambah Bank')

@section('content')
<div x-data="post" class="row mt-4 min-vh-100">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header pb-0">
                <div class="d-flex align-items-center">
                    <p class="mb-0">Form Bank</p>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm ms-auto">Kembali</a>
                    <button type="button" onclick="document.getElementById('form-create').submit();" class="btn btn-primary btn-sm ms-2">Simpan</button>
                </div>
            </div>
            <div class="card-body">
                <form id="form-create" action="{{ route('admin.bank_list.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <p class="text-xs text-secondary fst-italic">Inputan yang ditandai dengan tanda bintang (*) wajib diisi.</p>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name" class="form-control-label">Nama Bank <span>*</span></label>
                                <input class="form-control" type="text" id="name" name="name" placeholder="Nama Bank" >
                                @error('name')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="code" class="form-control-label">Kode Bank <span>*</span></label>
                                <input class="form-control" type="text" id="code" name="code" placeholder="Kode Bank" >
                                @error('code')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="account_number" class="form-control-label">No Rekening <span>*</span></label>
                                <input class="form-control" type="text" id="account_number" name="account_number" placeholder="No Rekening" >
                                @error('account_number')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="account_name" class="form-control-label">Pemilik Rekening <span>*</span></label>
                                <input class="form-control" type="text" id="account_name" name="account_name" placeholder="Pemilik Rekening" >
                                @error('account_name')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="image" class="form-control-label">Logo</label>
                                <input class="form-control" type="file" id="image" name="image">
                                @error('image')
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
