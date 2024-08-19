@extends('layouts.layout_dashboard')

@section('title', 'Edit Pembayaran Zakat')

@section('content')
<div x-data="payment" class="row mt-4 min-vh-100">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header pb-0">
                <div class="d-flex align-items-center">
                    <p class="mb-0">Form Pembayaran Zakat</p>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm ms-auto">Kembali</a>
                    @if ($data->status == 'pending')
                    <button type="button" x-on:click="page='confirm'" class="btn btn-dark btn-sm ms-2">Form Konfirmasi</button>
                    <button type="button" x-on:click="page='cancel'" class="btn btn-dark btn-sm ms-2">Form Pembatalan</button>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <template x-if="page == 'confirm'">
                    <form id="form-confirm" action="{{ route('admin.zakat_payment.confirm', $data->id) }}" method="post">
                        @csrf
                        @method('put')
                        <div class="row">
                            <div class="col-md-12">
                                <p class="text-xs text-secondary fst-italic">Inputan yang ditandai dengan tanda bintang (*) wajib diisi.</p>
                            </div>
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="person_title" class="form-control-label">Sapaan</label>
                                            <input class="form-control bg-white" type="text" id="person_title" name="person_title" placeholder="Sapaan" value="{{ \App\Models\ZakatPayment::personTitles()[$data->person_title] }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name" class="form-control-label">Nama Donatur</label>
                                            <input class="form-control bg-white" type="text" id="name" name="name" placeholder="Nama Donatur" value="{{ $data->name }}" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email" class="form-control-label">Email</label>
                                            <input class="form-control bg-white" type="email" id="email" name="email" placeholder="Email" value="{{ $data->email }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="phone" class="form-control-label">No Telepon</label>
                                            <input class="form-control bg-white" type="text" id="phone" name="phone" placeholder="No Telepon" value="{{ $data->phone }}" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="amount" class="form-control-label">Nominal Zakat</label>
                                            <input class="form-control bg-white" type="text" id="amount" name="amount" placeholder="Nominal" value="{{ number_format($data->amount,0,',','.') }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="bank" class="form-control-label">Bank Tujuan</label>
                                            <input class="form-control bg-white" type="text" id="bank" name="bank" placeholder="Bank" value="{{ $data->bank->name .' - '. $data->bank->account_number }}" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="date" class="form-control-label">Tanggal Pembayaran </label>
                                            <input class="form-control bg-white" type="date" id="date" name="date" placeholder="Tanggal" value="{{ $data->created_at->format('Y-m-d') }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="proof" class="form-control-label">Bukti Pembayaran</label>
                                            <a href="{{ asset('storage/proof/payment/' . $data->proof) }}" class="d-block text-danger text-sm" target="_blank" rel="noopener noreferrer">{{ $data->proof }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="status" class="d-block form-control-label">Status</label>
                                            <span class="badge px-4 py-2 rounded-2 @if ($data->status == 'completed')
                                            bg-success
                                            @elseif ($data->status == 'cancelled')
                                            bg-secondary
                                            @else
                                            bg-info
                                            @endif text-xs">{{ \App\Models\ZakatPayment::statuses()[$data->status] }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if ($data->status == 'pending')
                        <div class="col-md-12 mt-4">
                            <p class="text-xs text-secondary fst-italic">*Tekan tombol konfirmasi pembayaran untuk update status pembayaran ke donatur.</p>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Konfirmasi Pembayaran</button>
                        @endif
                        @if ($data->status != 'pending')
                        <div class="col-md-12 mt-4">
                            <p class="text-xs text-secondary fst-italic">*Notifikasi akan dikirimkan ke donatur melalui whatsapp web. Pastikan whatsapp admin sudah login di perangkat yang sama.</p>
                        </div>
                        <a target="_blank" href="javascript:void(0);" x-on:click="sendNotifWa('{{ $data->phone }}', '{{ $message }}')" class="btn btn-primary btn-sm"><i class="fab fa-whatsapp me-2"></i> Kirim Notifikasi</a>
                        @endif
                    </form>
                </template>
                @if ($data->status == 'pending')
                <template x-if="page=='cancel'">
                    <form id="form-cancel" action="{{ route('admin.zakat_payment.cancel', $data->id) }}" method="post" class="mt-4">
                        @csrf
                        @method('put')
                        <div class="row">
                            <div class="col-md-12">
                                <p class="text-xs text-secondary fst-italic">Inputan yang ditandai dengan tanda bintang (*) wajib diisi.</p>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="remarks" class="form-control-label">Alasan pembatalan</label>
                                    <input class="form-control" type="text" id="remarks" name="remarks" placeholder="Alamat">
                                </div>
                                @error('remarks')
                                <span class="text-danger text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12 mt-4">
                            <p class="text-xs text-secondary fst-italic">*Pastikan sudah sesuai, pembatalan pembayaran tidak bisa dikembalikan.</p>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Batalkan Pembayaran</button>
                    </form>
                </template>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bs5-lightbox@1.8.3/dist/index.bundle.min.js"></script>
<script>
    var csrf = document.querySelector('meta[name="csrf-token"]').content;

    // alpine js
    document.addEventListener('alpine:init', () => {
        Alpine.data('payment', () => ({
            page: 'confirm',
            sendNotifWa(phone, message) {
                const win = window.open(`https://wa.me/${phone}?text=${encodeURIComponent(message)}`, '_blank');
            }
        }));
    });
</script>
@endpush