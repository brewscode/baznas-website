@extends('layouts.layout_dashboard')

@section('title', 'Edit Halaman')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
@endpush

@section('content')
<div x-data="post" class="row mt-4 min-vh-100">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header pb-0">
                <div class="d-flex align-items-center">
                    <p class="mb-0">Form Halaman</p>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm ms-auto">Kembali</a>
                    <button type="button" onclick="document.getElementById('form-create').submit();" class="btn btn-primary btn-sm ms-2">Simpan</button>
                </div>
            </div>
            <div class="card-body">
                <form id="form-create" action="{{ route('admin.page.update', $data->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="row">
                        <div class="col-md-12">
                            <p class="text-xs text-secondary fst-italic">Inputan yang ditandai dengan tanda bintang (*) wajib diisi.</p>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="title" class="form-control-label">Judul Halaman <span>*</span></label>
                                <input class="form-control" type="text" id="title" name="title" placeholder="Judul" x-model.debounce.1000ms="title" value="{{ $data->title }}">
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
                                <label for="body" class="form-control-label">Konten Halaman <span>*</span></label>
                                <textarea class="form-control" rows="1" id="body" name="body">{!! $data->body !!}</textarea>
                                @error('body')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="thumbnail" class="form-control-label">Gambar Thumbnail</label>
                                <input class="form-control" type="file" id="thumbnail" name="thumbnail">
                                @error('thumbnail')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        @if ($data->thumbnail)
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-control-label w-100">Thumbnail Saat Ini</label>
                                <div class="d-inline-block w-auto position-relative">
                                    <a href="{{ asset('storage/images/thumbnail/' . $data->thumbnail) }}" data-toggle="lightbox" data-gallery="thumbnail-article" class="col-md-12">
                                        <img src="{{ asset('storage/images/thumbnail/' . $data->thumbnail) }}" alt="Gambar Thumbnail" width="300px" height="300px" class="img-thumbnail object-fit-cover">
                                    </a>
                                    <a href="javascript:void(0);" onclick="deleteRow('{{ $data->id }}')" class="position-absolute btn btn-xs bg-danger rounded text-white bottom-0 end-0 mb-0">
                                        <i class="fas fa-trash-alt"></i>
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
                                <label for="is_active" class="form-control-label">Status</label>
                                <div class="form-check form-switch">
                                    <input name="is_active" value="1" class="form-check-input" type="checkbox" id="is_active" @if ($data->is_active)
                                    checked
                                    @endif>
                                    <label class="form-check-label" for="is_active">Tampilkan</label>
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

<form action="" method="post" id="form-delete-row" class=" d-none">
    @csrf
    @method('delete')
</form>

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bs5-lightbox@1.8.3/dist/index.bundle.min.js"></script>
<script>
    var csrf = document.querySelector('meta[name="csrf-token"]').content;

    // alpine js
    document.addEventListener('alpine:init', () => {
        Alpine.data('post', () => ({
            slug: '',
            title: '',
            init() {
                this.$watch('title', () => {
                        this.generateSlug();
                    }),
                    this.title = "{{ $data->title }}"
            },
            async generateSlug() {
                let url = "{{ route('api.post.generate_slug') }}";
                await fetch(url, {
                        method: 'post',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf
                        },
                        body: JSON.stringify({
                            title: this.title
                        })
                    })
                    .then(async response => {
                        if (response.status >= 200 && response.status < 300)
                            return await response.json()
                        throw await response.json()
                    })
                    .then(data => {
                        this.slug = data;
                    })
                    .catch(error => {
                        Swal.fire({
                            position: 'bottom',
                            toast: true,
                            icon: 'error',
                            title: 'Failed',
                            text: error.message,
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true,
                        });
                    });
            }
        }));
    });

    // jquery
    $(document).ready(function() {

        $('#body').summernote({
            minHeight: 300,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear', 'strikethrough', 'superscript', 'subscript']],
                ['fontname', ['fontname']],
                ['fontsize', ['fontsize']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']],
            ]
        });

    });

    function deleteRow(id) {
        Swal.fire({
            title: "Konfirmasi",
            text: "Anda yakin akan menghapus gambar thumbnail?",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#5e72e4",
            cancelButtonColor: "#f5365c",
            confirmButtonText: "Delete"
        }).then((result) => {
            let formDelete = document.getElementById('form-delete-row');
            if (result.isConfirmed) {
                if (formDelete) {
                    let urlDelete = "{{ route('admin.post.delete_thumbnail', ':id') }}";
                    urlDelete = urlDelete.replace(':id', id);
                    formDelete.action = urlDelete;
                    formDelete.submit();
                }
            }
        });
    }
</script>
@endpush