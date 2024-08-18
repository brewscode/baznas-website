@extends('layouts.layout_dashboard')

@section('title', 'Pengaturan Url Social Media')

@section('content')
<div x-data="sociallink" class="row mt-4 min-vh-100">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header pb-0">
                <div class="d-flex align-items-center">
                    <p class="mb-0">Pengaturan Url Social Media</p>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm ms-auto">Kembali</a>
                    <button type="button" onclick="document.getElementById('form-edit').submit();" class="btn btn-primary btn-sm ms-2">Simpan</button>
                </div>
            </div>
            <div class="card-body">
                <form id="form-edit" action="{{ route('admin.sociallink.store') }}" method="post">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="title" class="form-control-label">Judul</label>
                                        <input class="form-control" type="text" id="title" name="title" x-model="title" placeholder="Judul Link" value="">
                                        @error('title')
                                        <span class="text-danger text-xs">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="url" class="form-control-label">Url</label>
                                        <input class="form-control" type="text" id="url" name="url" x-model="url" placeholder="Url" value="">
                                        @error('url')
                                        <span class="text-danger text-xs">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="icon" class="form-control-label">Icon</label>
                                        <input class="form-control" type="text" id="icon" name="icon" x-model="icon" placeholder="font awesome class" value="">
                                        @error('icon')
                                        <span class="text-danger text-xs">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <hr>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <h5 class="text-default fs-6 fw-bold">List Url Sosial Media</h5>
                        @foreach ($data as $item)
                        <div class="d-flex flex-column mt-2 border border secondary py-2 px-3 rounded-2">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <h5 class="text-default text-sm fw-bold m-0">
                                    {{ $item->title }} :
                                </h5>
                                <p class="text-primary text-sm fw-normal m-0">{{ $item->url }}</p>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span x-on:click="edit('{{ $item }}')" class="text-success text-xs fw-bold mt-2 cursor-pointer">Edit</span>
                                <a href="javascript:deleteRow('{{ $item->id }}');" class="text-danger text-xs fw-bold mt-2">Delete</a>
                            </div>

                        </div>
                        @endforeach
                    </div>
                </div>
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
<script>
    var csrf = document.querySelector('meta[name="csrf-token"]').content;

    // alpine js
    document.addEventListener('alpine:init', () => {
        Alpine.data('sociallink', () => ({
            editlink: false,
            title: '',
            url: '',
            icon: '',
            edit(data) {
                var dataParse = JSON.parse(data);
                this.title = dataParse.title;
                this.url = dataParse.url;
                this.icon = dataParse.icon;
            }
        }));
    });

    function deleteRow(id) {
        Swal.fire({
            title: "Konfirmasi",
            text: "Anda yakin akan menghapus data?",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#5e72e4",
            cancelButtonColor: "#f5365c",
            confirmButtonText: "Delete"
        }).then((result) => {
            let formDelete = document.getElementById('form-delete-row');
            if (result.isConfirmed) {
                if (formDelete) {
                    let urlDelete = "{{ route('admin.sociallink.destroy', ':id') }}";
                    urlDelete = urlDelete.replace(':id', id);
                    formDelete.action = urlDelete;
                    formDelete.submit();
                }
            }
        });
    }
</script>
@endpush