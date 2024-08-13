@extends('layouts.layout_dashboard')

@section('title', 'Tambah Menu ')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
@endpush

@section('content')
<div class="row mt-4 min-vh-100">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header pb-0">
                <div class="d-flex align-items-center">
                    <p class="mb-0">Form Menu</p>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm ms-auto">Kembali</a>
                    <button type="button" onclick="document.getElementById('form-create').submit();" class="btn btn-primary btn-sm ms-2">Simpan</button>
                </div>
            </div>
            <div class="card-body">
                <form id="form-create" action="{{ route('admin.menu.store') }}" method="post">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="label" class="form-control-label">Label Menu</label>
                                <input class="form-control" type="text" id="label" name="label" placeholder="Label">
                                @error('label')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="url" class="form-control-label">Url Menu</label>
                                <input class="form-control" type="text" id="url" name="url" placeholder="Url">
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
                                    <option value="{{ $item->id }}">{{ $item->label }}</option>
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

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    // categories select
    $('#parent_id').select2({
            placeholder: "Pilih",
            theme: "bootstrap-5",
    });
</script>
@endpush