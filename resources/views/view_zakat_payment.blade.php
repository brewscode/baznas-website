@extends('layouts.layout_page')

@section('title', 'Bayar Zakat')

@section('content')
<h1 class="text-xl lg:text-3xl text-hitambaznas font-semibold text-center mb-10">Bayar Zakat</h1>
<div x-cloak x-data="payment" class="text-sm lg:text-base text-hitambaznas font-light mb-10">

    <form action="{{ route('zakat_payment.store') }}" method="post" id="form-payment" class="d-none" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="zakat_type_id" :value="zakatType">
        <input type="hidden" name="person_title" :value="personTitle">
        <input type="hidden" name="name" :value="personName">
        <input type="hidden" name="phone" :value="personPhone">
        <input type="hidden" name="email" :value="personEmail">
        <input type="hidden" name="amount" :value="parseInt(demaskValue(amount) == '' ? 0 : demaskValue(amount))">
        <input type="hidden" name="bank_id" :value="bankId">
        <input type="file" x-ref="proof" name="proof" class="hidden">
    </form>

    <template x-if="step == 'informasi'">
        <div>
            <div class="max-w-md mx-auto mb-4">
                <label for="zakat_type_option" class="block mb-2 text-sm lg:text-base font-normal text-gray-900 whitespace-nowrap">Jenis Zakat <span>*</span></label>
                <select id="zakat_type_option" x-on:change="handleSelect" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                    <option value="">Pilih</option>
                    @foreach ($zakatTypes as $item)
                    <option value="{{ $item->id }}" data-child="{{ $item->children }}">{{ $item->name }}</option>
                    @endforeach
                </select>
                @error('zakat_type_id')
                <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <template x-if="pilihanZakat.length > 0">
                <div class="max-w-md mx-auto mb-4">
                    <label for="zakat_sub_type_option" class="block mb-2 text-sm lg:text-base font-normal text-gray-900 whitespace-nowrap">Pilihan Zakat <span>*</span></label>
                    <select id="zakat_sub_type_option" x-on:change="handleSelect2" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                        <option value="">Pilih</option>
                        <template x-for="item in pilihanZakat">
                            <option :value="item.id" x-text="item.name"></option>
                        </template>
                    </select>
                </div>
            </template>

            <div class="max-w-md mx-auto mb-4">
                <label for="amount" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Nominal Zakat <span>*</span></label>
                <input type="text" id="amount" name="amount" x-model="amount" x-mask:dynamic="$money($input, ',', '.')" class="bg-white border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="0">
                @error('amount')
                <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div class="max-w-md mx-auto mb-4">
                <label for="title" class="block mb-2 text-sm lg:text-base font-normal text-gray-900 whitespace-nowrap">Sapaan <span>*</span></label>
                <select id="title" x-model="personTitle" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" x-model="jenisZakat">
                    <option value="">Pilih</option>
                    @foreach ($personTitles as $key => $item)
                    <option value="{{ $key }}">{{ $item }}</option>
                    @endforeach
                </select>
                @error('person_title')
                <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div class="max-w-md mx-auto mb-4">
                <label for="name" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Nama Lengkap <span>*</span></label>
                <input type="text" id="name" name="name" x-model="personName" class="bg-white border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Nama Lengkap">
                @error('name')
                <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div class="max-w-md mx-auto mb-4">
                <label for="phone" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">No Telepon <span>*</span></label>
                <input type="text" id="phone" name="phone" x-model="personPhone" class="bg-white border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="628xxxx...">
                @error('phone')
                <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div class="max-w-md mx-auto mb-4">
                <label for="email" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Email</label>
                <input type="email" id="email" name="email" x-model="personEmail" class="bg-white border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Email">
                @error('email')
                <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <p class="max-w-md mx-auto">
                *Dengan mengisi formulir ini, donatur akan menerima Bukti Setor Zakat (BSZ), laporan penyaluran, info layanan BAZNAS melalui whatsapp
            </p>

            <div class="max-w-md mx-auto mb-4 flex items-center gap-4">
                <button type="button" x-on:click="step='pembayaran'" class="w-full text-sm lg:text-base bg-hijaubaznas text-white px-10 py-2.5 rounded-lg font-semibold mt-6 text-center hover:bg-kuningbaznas1 transition-all duration-500 shadow-lg">Lanjutkan Pembayaran</button>
            </div>

            <div class="max-w-md mx-auto mb-4 flex items-center gap-4 mt-14">
                <p class="block mb-2 text-sm lg:text-base font-medium text-gray-900">Daftar Rekening BAZNAS</p>
            </div>
            <div class="max-w-md mx-auto flex flex-col gap-2">
                @foreach ($dataBank as $item)
                <div class="relative flex flex-row items-center gap-2 bg-white border border-gray-100 box-border rounded-xl shadow-lg hover:shadow-2xl px-2 py-1.5 transition-all duration-300">
                    <div class="flex items-center justify-center w-16 h-16 bg-gray-200 overflow-hidden">
                        <img src="{{ asset('storage/images/bank/' . $item->image) }}" alt="Thumbnail {{ $item->name }}" width="100%" height="100%" class="object-contain object-center h-16 w-16">
                    </div>
                    <div class="flex-1 flex flex-col">
                        <p class="block mb-2 text-xs font-medium text-gray-900">{{ $item->name }}</p>
                        <p class="block mb-2 text-xs font-normal text-gray-900">{{ 'Nama. Rekening: ' . $item->account_name }}</p>
                        <p class="block text-xs font-normal text-gray-900">{{ 'No. Rekening: ' . $item->account_number }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </template>

    <template x-if="step == 'pembayaran'">
        <div>
            <div class="max-w-md mx-auto mb-4">
                <label class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Metode Pembayaran <span>*</span></label>
                <ul class="grid w-full gap-6 grid-cols-1">
                    @foreach ($bankLists as $item)
                    <li>
                        <input type="radio" id="{{ 'bank-'.$item->id }}" name="bank_id" x-model="bankId" value="{{ $item->id }}" class="hidden peer" required />
                        <label for="{{ 'bank-'.$item->id }}" class="inline-flex items-center justify-between w-full p-5 text-gray-500 bg-white border border-gray-200 rounded-lg cursor-pointer peer-checked:border-hijaubaznas peer-checked:text-hitambaznas hover:text-gray-600 hover:bg-gray-100">
                            <div class="w-24 mr-6">
                                <img src="{{ asset('storage/images/bank/'. $item->image) }}" alt="logo-bank" class="h-24 w-24 object-contain object-center">
                            </div>
                            <div class="flex-1 block">
                                <div class="w-full text-base lg:text-lg font-semibold">{{ $item->name }}</div>
                                <div class="w-full text-sm lg:text-base font-semibold mt-2">{{ $item->account_name }}</div>
                                <div class="w-full text-sm lg:text-base">{{ $item->account_number }}</div>
                            </div>
                        </label>
                    </li>
                    @endforeach
                </ul>
                @error('bank_id')
                <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>
            <div class="max-w-md mx-auto mb-4">
                <label for="proof" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Unggah Bukti <span>*</span></label>
                <input type="file" id="proof" name="proof" @change="handleFile" class="bg-white border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                @error('proof')
                <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>
            <p class="max-w-md mx-auto">
                *Bukti pembayaran yang dikirim akan kami verifikasi. Setelah itu akan kami informasikan melalui whatsapp.
            </p>
            <div class="max-w-md mx-auto mb-4 flex flex-col items-center gap-4">
                <button type="button" x-on:click="submit" class="w-full text-sm lg:text-base bg-hijaubaznas text-white px-10 py-2.5 rounded-lg font-semibold mt-6 text-center hover:bg-kuningbaznas1 transition-all duration-500 shadow-lg">Konfirmasi</button>
                <button type="button" x-on:click="step='informasi'" class="w-full text-sm lg:text-base bg-hitambaznas text-white px-10 py-2.5 rounded-lg font-semibold text-center hover:bg-kuningbaznas1 transition-all duration-500 shadow-lg">kembali</button>
            </div>
        </div>
    </template>

</div>

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    var errorMsg = "{{ session()->get('error') }}"
    if (errorMsg) {
        Swal.fire({
            title: "Failed",
            text: errorMsg,
            icon: "error",
        });
    }

    var successMsg = "{{ session()->get('success') }}"
    if (successMsg) {
        Swal.fire({
            title: "Success",
            text: successMsg,
            icon: "success",
        });
    }
</script>
<script>
    var csrf = document.querySelector('meta[name="csrf-token"]').content;

    // alpine js
    document.addEventListener('alpine:init', () => {
        Alpine.data('payment', () => ({
            pilihanZakat: [],
            zakatType: null,
            personTitle: null,
            personName: null,
            personPhone: null,
            personEmail: null,
            amount: null,
            bankId: null,
            proof: null,
            step: 'informasi',
            demaskValue(value) {
                let res = value == null ? '' : value.toString().replaceAll('$', '').replaceAll('.', '')
                return res;
            },
            handleSelect(el) {
                let valueOption = el.target.options[event.target.selectedIndex].value;
                let child = [];
                if (valueOption != '') {
                    child = JSON.parse(el.target.options[event.target.selectedIndex].dataset.child);
                }
                this.pilihanZakat = child;

                if (child.length == 0) {
                    this.zakatType = valueOption
                } else {
                    this.zakatType = null
                }

            },
            handleSelect2(el) {
                let valueOption = el.target.options[event.target.selectedIndex].value;
                this.zakatType = valueOption
            },
            handleFile(el) {
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(el.target.files[0]);
                this.$refs.proof.files = dataTransfer.files;
            },
            submit() {
                let formPayment = document.getElementById('form-payment');
                if (formPayment) {
                    formPayment.submit();
                }
            }
        }));
    });
</script>
@endpush