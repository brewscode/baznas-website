@extends('layouts.layout_dashboard')

@section('title', 'Edit Bank')

@section('content')
<div x-data="album" class="row mt-4 min-vh-100">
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
                <form id="form-create" action="{{ route('admin.bank_list.update', $data->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="row">
                        <div class="col-md-12">
                            <p class="text-xs text-secondary fst-italic">Inputan yang ditandai dengan tanda bintang (*) wajib diisi.</p>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name" class="form-control-label">Nama Bank <span>*</span></label>
                                <input class="form-control" type="text" id="name" name="name" placeholder="Nama Bank" value="{{ $data->name }}">
                                @error('name')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="code" class="form-control-label">Kode Bank <span>*</span></label>
                                <input class="form-control" type="text" id="code" name="code" placeholder="Kode Bank" value="{{ $data->code }}">
                                @error('code')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="account_number" class="form-control-label">No Rekening <span>*</span></label>
                                <input class="form-control" type="text" id="account_number" name="account_number" placeholder="No Rekening" value="{{ $data->account_number }}">
                                @error('account_number')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="account_name" class="form-control-label">Pemilik Rekening <span>*</span></label>
                                <input class="form-control" type="text" id="account_name" name="account_name" placeholder="Pemilik Rekening" value="{{ $data->account_name }}">
                                @error('account_name')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        @if ($data->image)
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-control-label w-100">Logo Saat Ini</label>
                                <div class="d-inline-block h-100 w-auto position-relative">
                                    <a href="{{ asset('storage/images/bank/' . $data->image) }}" data-toggle="lightbox" data-gallery="image" class="col-md-12">
                                        <img src="{{ asset('storage/images/bank/' . $data->image) }}" alt="Gambar Thumbnail" width="100px" height="100px" class="img-thumbnail" style="height: 100px;object-fit:cover">
                                    </a>
                                </div>
                                @error('prev_thumbnail')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        @endif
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

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bs5-lightbox@1.8.3/dist/index.bundle.min.js"></script>
@endpush