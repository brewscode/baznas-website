@extends('layouts.layout_dashboard')

@section('title', 'Setting Landing Page')

@section('content')
<div class="row mt-4 min-vh-100">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header pb-0">
                <div class="d-flex align-items-center">
                    <p class="mb-0">Pengaturan Landing Page</p>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm ms-auto">Kembali</a>
                    <button type="button" onclick="document.getElementById('form-edit').submit();" class="btn btn-primary btn-sm ms-2">Simpan</button>
                </div>
            </div>
            <div class="card-body">
                <form id="form-edit" action="{{ route('admin.landingpage.store') }}" method="post">
                    @csrf
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <h5 class="text-default fs-6 fw-bold">Section Hero</h5>
                            <div class="border-bottom py-1">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="hero_title" class="form-control-label">Judul</label>
                                <input class="form-control" type="text" id="hero_title" name="hero_title" placeholder="Judul" value="{{ $data->hero_title ?? '' }}">
                                @error('hero_title')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="hero_description" class="form-control-label">Deskripsi</label>
                                <input class="form-control" type="text" id="hero_description" name="hero_description" placeholder="Deskripsi" value="{{ $data->hero_description ?? '' }}">
                                @error('hero_description')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="hero_cta_button_label" class="form-control-label">Label Tombol CTA</label>
                                <input class="form-control" type="text" id="hero_cta_button_label" name="hero_cta_button_label" placeholder="Label" value="{{ $data->hero_cta_button_label ?? '' }}">
                                @error('hero_cta_button_label')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-12 mb-3">
                            <h5 class="text-default fs-6 fw-bold">Section Footer</h5>
                            <div class="border-bottom py-1">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="office_address" class="form-control-label">Alamat</label>
                                <input class="form-control" type="text" id="office_address" name="office_address" placeholder="Alamat" value="{{ $data->office_address ?? '' }}">
                                @error('office_address')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="office_email" class="form-control-label">Email</label>
                                <input class="form-control" type="email" id="office_email" name="office_email" placeholder="Email" value="{{ $data->office_email ?? '' }}">
                                @error('office_email')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="office_phone" class="form-control-label">Telepon</label>
                                <input class="form-control" type="text" id="office_phone" name="office_phone" placeholder="Telepon" value="{{ $data->office_phone ?? '' }}">
                                @error('office_phone')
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
