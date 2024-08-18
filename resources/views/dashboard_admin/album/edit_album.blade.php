@extends('layouts.layout_dashboard')

@section('title', 'Edit Album Foto')

@section('content')
<div x-data="album" class="row mt-4 min-vh-100">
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
                <form id="form-create" action="{{ route('admin.album.update', $data->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="row">
                        <div class="col-md-12">
                            <p class="text-xs text-secondary fst-italic">Inputan yang ditandai dengan tanda bintang (*) wajib diisi.</p>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name" class="form-control-label">Nama Album <span>*</span></label>
                                <input class="form-control" type="text" id="name" name="name" placeholder="Nama Album" value="{{ $data->name }}">
                                @error('name')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        @if ($data->cover_image)
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-control-label w-100">Thumbnail Saat Ini</label>
                                <div class="d-inline-block h-100 w-auto position-relative">
                                    <a href="{{ asset('storage/images/gallery/thumbnail/' . $data->cover_image) }}" data-toggle="lightbox" data-gallery="thumbnail-article" class="col-md-12">
                                        <img src="{{ asset('storage/images/gallery/thumbnail/' . $data->cover_image) }}" alt="Gambar Thumbnail" width="100px" height="100px" class="img-thumbnail" style="height: 100px;object-fit:cover">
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
                                <label for="cover_image" class="form-control-label">Upload Thumbnail </label>
                                <input class="form-control" type="file" id="cover_image" name="cover_image">
                                @error('cover_image')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    @if (count($listImages) > 0)
                    <hr style="border-top: 1px solid black;">

                    <div class="w-100 pb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="d-inline-block m-0">Foto Album</p>
                        </div>
                        <div class="mt-4">
                            <p class="text-xs text-secondary fst-italic">Berikut ini foto yang sudah ada di album. Gunakan tombol delete untuk menghapus foto.</p>
                        </div>
                        <div class="d-flex flex-wrap gap-4 mt-4">
                            @foreach ($listImages as $itemImage)
                            <div class="d-inline-block h-100 w-auto position-relative" style="width: 100px!important;">
                                <a href="{{ asset('storage/images/gallery/' . $itemImage->image) }}" data-toggle="lightbox" data-gallery="album-photo" class="col-md-12">
                                    <img src="{{ asset('storage/images/gallery/' . $itemImage->image) }}" alt="Foto Album" width="100px" height="100px" class="img-thumbnail" style="height: 100px;object-fit:cover">
                                </a>
                                <a href="javascript:void(0);" title="Hapus Foto" onclick="deleteRow('{{ $itemImage->id }}')" class="position-absolute btn btn-xs bg-danger rounded text-white bottom-0 end-0 mb-0">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <hr style="border-top: 1px solid black;">

                    <div class="w-100 pb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="d-inline-block m-0">Upload Foto Album</p>
                            <button type="button" x-on:click="counterImage++" id="newImage" title="Tambah Foto" class="btn btn-primary btn-sm m-0"><i class="fas fa-plus"></i></button>
                        </div>
                        <div class="row" id="listImage">
                            <div class="col-md-12 mt-4">
                                <p class="text-xs text-secondary fst-italic">Gunakan tombol + untuk memilih lebih dari 1 gambar.</p>
                            </div>
                            <template x-for="i in counterImage">
                                <div class="col-md-12 mb-4" id="itemImage">
                                    <div class="d-flex align-items-end justify-content-between gap-4">
                                        <div class="w-100 form-group mb-0">
                                            <label for="image" class="form-control-label">Upload Foto - <span x-text="i"></span></label>
                                            <input class="form-control" type="file" id="image" name="image[]">
                                            @error('image')
                                            <span class="text-danger text-xs">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <template x-if="counterImage > 1">
                                            <button type="button" x-on:click="counterImage > 1 && counterImage--" id="removeImage" title="Hapus Foto" class="btn btn-danger btn-sm m-0"><i class="fas fa-times"></i></button>
                                        </template>
                                    </div>
                                </div>
                            </template>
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
<script src="https://cdn.jsdelivr.net/npm/bs5-lightbox@1.8.3/dist/index.bundle.min.js"></script>
<script>
    var csrf = document.querySelector('meta[name="csrf-token"]').content;

    // alpine js
    document.addEventListener('alpine:init', () => {
        Alpine.data('album', () => ({
            counterImage: 1,
        }));
    });

    function deleteRow(id) {
        Swal.fire({
            title: "Konfirmasi",
            text: "Anda yakin akan menghapus foto?",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#5e72e4",
            cancelButtonColor: "#f5365c",
            confirmButtonText: "Delete"
        }).then((result) => {
            let formDelete = document.getElementById('form-delete-row');
            if (result.isConfirmed) {
                if (formDelete) {
                    let urlDelete = "{{ route('admin.album.delete_image', ':id') }}";
                    urlDelete = urlDelete.replace(':id', id);
                    formDelete.action = urlDelete;
                    formDelete.submit();
                }
            }
        });
    }
</script>
@endpush