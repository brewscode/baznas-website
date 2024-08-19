@extends('layouts.layout_dashboard')

@section('title', 'Data Pembayaran Zakat')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="{{ asset('assets/css/style-datatable.css') }}">
@endpush

@section('content')
<div class="row mt-4">
    <div class="col-12">
        <a href="{{ route('admin.report.create') }}" class="btn btn-success"><i class="fas fa-plus me-2"></i> Tambah</a>
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Data Pembayaran Zakat</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table id="table-datatable" class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">ID</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Jenis Zakat</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Donatur</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Tanggal</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Nominal</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                                <th class="text-uppercase text-secondary text-xxs opacity-7 ps-2">Aksi</th>
                            </tr>
                        </thead>
                    </table>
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
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/2.1.2/js/dataTables.min.js"></script>
<script src="{{ asset('assets/js/plugins/dataTables.bootstrap5.js') }}"></script>
<script type="text/javascript">
    var table = $('#table-datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.zakat_payment.view') }}",
        columns: [{
                width: '5%',
                data: 'id',
                name: 'id',
            },
            {
                width: '25%',
                data: 'zakat_type',
                name: 'zakat_type'
            },
            {
                width: '25%',
                data: 'donatur',
                name: 'donatur'
            },
            {
                width: '25%',
                data: 'date',
                name: 'date'
            },
            {
                width: '25%',
                data: 'amount',
                name: 'amount'
            },
            {
                width: '5%',
                data: 'status',
                name: 'status'
            },
            {
                width: 'auto',
                data: 'action',
                name: 'action'
            },
        ],
        layout: {
            bottomEnd: {
                paging: {
                    type: 'simple_numbers'
                }
            }
        }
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
                    let urlDelete = "{{ route('admin.zakat_payment.destroy', ':id') }}";
                    urlDelete = urlDelete.replace(':id', id);
                    formDelete.action = urlDelete;
                    formDelete.submit();
                }
            }
        });
    }
</script>
@endpush