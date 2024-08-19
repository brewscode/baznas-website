@extends('layouts.layout_page')

@section('title', 'Kalkulator Zakat')

@section('content')
<h1 class="text-xl lg:text-3xl text-hitambaznas font-semibold text-center mb-10">Kalkulator Zakat</h1>
<div x-data="calculator" class="text-sm lg:text-base text-hitambaznas font-light mb-10">

    <div class="max-w-md mx-auto mb-4 flex items-center gap-4">
        <label for="countries" class="block mb-2 text-sm lg:text-base font-medium text-gray-900 whitespace-nowrap">Jenis Zakat</label>
        <select id="countries" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" x-model="jenisZakat">
            <option value="penghasilan">Penghasilan</option>
            <option value="perusahaan">Perusahaan</option>
            <option value="perdagangan">Perdagangan</option>
            <option value="emas_perak">Emas/Perak</option>
        </select>
    </div>

    <template x-if="jenisZakat == 'penghasilan'">
        <p class="max-w-md mx-auto">
            Zakat penghasilan atau yang dikenal juga sebagai zakat profesi adalah bagian dari zakat maal yang wajib dikeluarkan atas harta yang berasal dari pendapatan / penghasilan rutin dari pekerjaan yang tidak melanggar syariah. Nishab zakat penghasilan sebesar 85 gram emas per tahun. Kadar zakat penghasilan senilai 2,5%. Dalam praktiknya, zakat penghasilan dapat ditunaikan setiap bulan dengan nilai nishab per bulannya adalah setara dengan nilai seperduabelas dari 85 gram emas, dengan kadar 2,5%. Jadi apabila penghasilan setiap bulan telah melebihi nilai nishab bulanan, maka wajib dikeluarkan zakatnya sebesar 2,5% dari penghasilannya tersebut.
            (Sumber: Al Qur'an Surah Al Baqarah ayat 267, Peraturan Menteri Agama Nomor 31 Tahun 2019, Fatwa MUI Nomor 3 Tahun 2003, dan pendapat Shaikh Yusuf Qardawi).
        </p>
    </template>

    <div class="max-w-md mx-auto mb-4 mt-4">
        <!-- Penghasilan -->
        <template x-if="jenisZakat == 'penghasilan'">
            <div>
                <div class="max-w-md mx-auto mb-4">
                    <label for="penghasilan_perbulan" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Gaji saya per bulan</label>
                    <div class="flex items-center gap-4">
                        <label for="penghasilan_perbulan" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Rp. </label>
                        <input type="text" id="penghasilan_perbulan" name="penghasilan_perbulan" x-model="penghasilanBulanan" x-mask:dynamic="$money($input, ',', '.')" class="bg-white border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="0">
                    </div>
                </div>
                <div class="max-w-md mx-auto mb-4">
                    <label for="penghasilan_lainnya" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Penghasilan lain-lain per bulan</label>
                    <div class="flex items-center gap-4">
                        <label for="penghasilan_lainnya" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Rp. </label>
                        <input type="text" id="penghasilan_lainnya" name="penghasilan_lainnya" x-model="penghasilanLainnya" x-mask:dynamic="$money($input, ',', '.')" class="bg-white border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="0">
                    </div>
                </div>
                <div class="max-w-md mx-auto mb-4">
                    <label for="total_penghasilan" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Jumlah penghasilan per bulan</label>
                    <div class="flex items-center gap-4">
                        <label for="total_penghasilan" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Rp. </label>
                        <input type="text" id="total_penghasilan" name="total_penghasilan" x-model="penghasilanTotal" x-mask:dynamic="$money($input, ',', '.')" class="bg-white border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="0" readonly>
                    </div>
                </div>
                <div class="max-w-md mx-auto mb-4">
                    <label for="nisab_pertahun" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Nisab per tahun</label>
                    <div class="flex items-center gap-4">
                        <label for="nisab_pertahun" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Rp. </label>
                        <input type="text" id="nisab_pertahun" name="nisab_pertahun" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="0" value="1" readonly>
                    </div>
                </div>
                <div class="max-w-md mx-auto mb-4">
                    <label for="nisab_perbulan" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Nisab per bulan</label>
                    <div class="flex items-center gap-4">
                        <label for="nisab_perbulan" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Rp. </label>
                        <input type="text" id="nisab_perbulan" name="nisab_perbulan" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="0" value="1" readonly>
                    </div>
                </div>
            </div>
        </template>
        <!-- Penghasilan -->

        <!-- Perusahaan -->
        <template x-if="jenisZakat == 'perusahaan'">
            <div>
                <div class="max-w-md mx-auto mb-4">
                    <div class="flex items-center mb-4">
                        <input id="sub_type_zakat_jasa" type="radio" value="jasa" name="subtype" x-model="jenisZakatPerusahaan" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 ">
                        <label for="sub_type_zakat_jasa" class="ms-2 text-sm font-medium text-gray-900">Jasa</label>
                    </div>
                    <div class="flex items-center mb-4">
                        <input id="sub_type_zakat_industri" type="radio" value="industri" name="subtype" x-model="jenisZakatPerusahaan" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 ">
                        <label for="sub_type_zakat_industri" class="ms-2 text-sm font-medium text-gray-900">Dagang/Industri</label>
                    </div>
                </div>
                <template x-if="jenisZakatPerusahaan == 'jasa'">
                    <div class="max-w-md mx-auto mb-4">
                        <label for="pendapatan_sebelum_pajak" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Pendapatan sebelum pajak</label>
                        <div class="flex items-center gap-4">
                            <label for="pendapatan_sebelum_pajak" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Rp. </label>
                            <input type="text" id="pendapatan_sebelum_pajak" name="pendapatan_sebelum_pajak" x-model="perusahaanJasaPendapatanSebelumPajak" x-mask:dynamic="$money($input, ',', '.')" class="bg-white border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="0">
                        </div>
                    </div>
                </template>
                <template x-if="jenisZakatPerusahaan == 'industri'">
                    <div>
                        <div class="max-w-md mx-auto mb-4">
                            <label for="activa_lancar" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Aktiva Lancar</label>
                            <div class="flex items-center gap-4">
                                <label for="activa_lancar" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Rp. </label>
                                <input type="text" id="activa_lancar" name="activa_lancar" x-model="perusahaanActivaLancar" x-mask:dynamic="$money($input, ',', '.')" class="bg-white border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="0">
                            </div>
                        </div>
                        <div class="max-w-md mx-auto mb-4">
                            <label for="pasiva_lancar" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Pasiva Lancar</label>
                            <div class="flex items-center gap-4">
                                <label for="pasiva_lancar" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Rp. </label>
                                <input type="text" id="pasiva_lancar" name="pasiva_lancar" x-model="perusahaanPasivaLancar" x-mask:dynamic="$money($input, ',', '.')" class="bg-white border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="0">
                            </div>
                        </div>
                        <div class="max-w-md mx-auto mb-4">
                            <label for="total_penghasilan_jasa_perbulan" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Jumlah penghasilan per bulan</label>
                            <div class="flex items-center gap-4">
                                <label for="total_penghasilan_jasa_perbulan" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Rp. </label>
                                <input type="text" id="total_penghasilan_jasa_perbulan" name="total_penghasilan_jasa_perbulan" x-model="perusahaanPenghasilanTotal" x-mask:dynamic="$money($input, ',', '.')" class="bg-white border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="0" readonly>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </template>
        <!-- Perusahaan -->

        <!-- perdagangan -->
        <template x-if="jenisZakat == 'perdagangan'">
            <div>
                <div class="max-w-md mx-auto mb-4">
                    <label for="aset_lancar" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Aset Lancar</label>
                    <div class="flex items-center gap-4">
                        <label for="aset_lancar" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Rp. </label>
                        <input type="text" id="aset_lancar" name="aset_lancar" x-model="perdaganganAsetLancar" x-mask:dynamic="$money($input, ',', '.')" class="bg-white border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="0">
                    </div>
                </div>
                <div class="max-w-md mx-auto mb-4">
                    <label for="laba" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Laba</label>
                    <div class="flex items-center gap-4">
                        <label for="laba" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Rp. </label>
                        <input type="text" id="laba" name="laba" x-model="perdaganganLaba" x-mask:dynamic="$money($input, ',', '.')" class="bg-white border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="0">
                    </div>
                </div>
                <div class="max-w-md mx-auto mb-4">
                    <label for="jumlah_perdagangan" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Jumlah</label>
                    <div class="flex items-center gap-4">
                        <label for="jumlah_perdagangan" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Rp. </label>
                        <input type="text" id="jumlah_perdagangan" name="jumlah_perdagangan" x-model="perdaganganTotal" x-mask:dynamic="$money($input, ',', '.')" class="bg-white border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="0">
                    </div>
                </div>
            </div>
        </template>
        <!-- perdagangan -->

        <!-- emas -->
        <template x-if="jenisZakat == 'emas_perak'">
            <div class="max-w-md mx-auto mb-4">
                <label for="emas" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Emas</label>
                <div class="flex items-center gap-4">
                    <label for="emas" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Rp. </label>
                    <input type="text" id="emas" name="emas" x-model="emasTotal" x-mask:dynamic="$money($input, ',', '.')" class="bg-white border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="0">
                </div>
            </div>
        </template>
        <!-- emas -->

        <template x-if="jumlahZakat">
            <div class="max-w-md mx-auto mb-4">
                <label for="jumlah_zakat" class="block mb-2 text-sm lg:text-base font-medium text-gray-900">Jumlah Wajib Zakat yang harus dibayarkan (2,5%)</label>
                <div class="flex items-center gap-4">
                    <label for="jumlah_zakat" class="block mb-2 text-sm lg:text-base font-normal text-gray-900">Rp. </label>
                    <input type="text" id="jumlah_zakat" name="jumlah_zakat" x-model="jumlahZakat" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm lg:text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="0" readonly>
                </div>
            </div>
        </template>

        <div class="max-w-md mx-auto mb-4 flex items-center gap-4">
            <button type="button" x-on:click="handleHitungZakat" class="w-full text-sm lg:text-base bg-hijaubaznas text-white px-10 py-2.5 rounded-lg font-semibold mt-6 text-center hover:bg-kuningbaznas1 transition-all duration-500 shadow-lg">Hitung Zakat</button>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script>
    var csrf = document.querySelector('meta[name="csrf-token"]').content;

    // alpine js
    document.addEventListener('alpine:init', () => {
        Alpine.data('calculator', () => ({
            jenisZakat: 'penghasilan',
            jenisZakatPerusahaan: 'jasa',
            // penghasilan
            penghasilanBulanan: null,
            penghasilanLainnya: null,
            penghasilanTotal: null,
            // perusahaan jasa
            perusahaanJasaPendapatanSebelumPajak: null,
            // perusahaan dagang
            perusahaanActivaLancar: null,
            perusahaanPasivaLancar: null,
            perusahaanPenghasilanTotal: null,
            // perdagangan
            perdaganganAsetLancar: null,
            perdaganganLaba: null,
            perdaganganTotal: null,
            // emas
            emasTotal: null,
            // total zakat
            jumlahZakat: null,
            init() {
                this.$watch('jenisZakat', (value) => {
                    this.jumlahZakat = '';
                })
                this.$watch('jenisZakatPerusahaan', (value) => {
                    this.jumlahZakat = '';
                })
                // penghasilan
                this.$watch('penghasilanBulanan', (value) => {
                    this.calculatePenghasilan()
                })
                this.$watch('penghasilanLainnya', (value) => {
                    this.calculatePenghasilan()
                })
                // perusahaan
                this.$watch('perusahaanActivaLancar', (value) => {
                    this.calculatePerusahaanIndustri()
                })
                this.$watch('perusahaanPasivaLancar', (value) => {
                    this.calculatePerusahaanIndustri()
                })
                // perdagangan
                this.$watch('perdaganganAsetLancar', (value) => {
                    this.calculatePerdagangan()
                })
                this.$watch('perdaganganLaba', (value) => {
                    this.calculatePerdagangan()
                })
            },
            calculatePenghasilan() {
                let _penghasilanBulanan = parseInt(this.demaskValue(this.penghasilanBulanan) == '' ? 0 : this.demaskValue(this.penghasilanBulanan));
                let _penghasilanLainnya = parseInt(this.demaskValue(this.penghasilanLainnya) == '' ? 0 : this.demaskValue(this.penghasilanLainnya));
                this.penghasilanTotal = this.formatRupiah((_penghasilanBulanan + _penghasilanLainnya).toString());
            },
            calculatePerusahaanIndustri() {
                let _perusahaanActivaLancar = parseInt(this.demaskValue(this.perusahaanActivaLancar) == '' ? 0 : this.demaskValue(this.perusahaanActivaLancar));
                let _perusahaanPasivaLancar = parseInt(this.demaskValue(this.perusahaanPasivaLancar) == '' ? 0 : this.demaskValue(this.perusahaanPasivaLancar));
                this.perusahaanPenghasilanTotal = this.formatRupiah((_perusahaanActivaLancar - _perusahaanPasivaLancar).toString());
            },
            calculatePerdagangan() {
                let _perdaganganAsetLancar = parseInt(this.demaskValue(this.perdaganganAsetLancar) == '' ? 0 : this.demaskValue(this.perdaganganAsetLancar));
                let _perdaganganLaba = parseInt(this.demaskValue(this.perdaganganLaba) == '' ? 0 : this.demaskValue(this.perdaganganLaba));
                this.perdaganganTotal = this.formatRupiah((_perdaganganAsetLancar + _perdaganganLaba).toString());
            },
            hitungZakatPenghasilan() {
                let hasil = 0;
                let _penghasilan = parseInt(this.demaskValue(this.penghasilanTotal));
                if (_penghasilan > 0) {
                    hasil = _penghasilan * 0.025;
                }
                return hasil;
            },
            hitungZakatPerusahaanJasa() {
                let hasil = 0;
                let _penghasilan = parseInt(this.demaskValue(this.perusahaanJasaPendapatanSebelumPajak));
                if (_penghasilan > 0) {
                    hasil = _penghasilan * 0.025;
                }
                return hasil;
            },
            hitungZakatPerusahaanIndustri() {
                let hasil = 0;
                let _penghasilan = parseInt(this.demaskValue(this.perusahaanPenghasilanTotal));
                if (_penghasilan > 0) {
                    hasil = _penghasilan * 0.025;
                }
                return hasil;
            },
            hitungZakatPerdagangan() {
                let hasil = 0;
                let _penghasilan = parseInt(this.demaskValue(this.perdaganganTotal));
                if (_penghasilan > 0) {
                    hasil = _penghasilan * 0.025;
                }
                return hasil;
            },
            hitungZakatEmas() {
                let hasil = 0;
                let _penghasilan = parseInt(this.demaskValue(this.emasTotal));
                if (_penghasilan > 0) {
                    hasil = _penghasilan * 0.025;
                }
                return hasil;
            },
            handleHitungZakat() {
                if (this.jenisZakat == 'penghasilan') {
                    this.jumlahZakat = this.hitungZakatPenghasilan() ? this.formatRupiah(this.hitungZakatPenghasilan().toString()) : '';
                }
                if (this.jenisZakat == 'perusahaan') {
                    if (this.jenisZakatPerusahaan == 'jasa') {
                        this.jumlahZakat = this.hitungZakatPerusahaanJasa() ? this.formatRupiah(this.hitungZakatPerusahaanJasa().toString()) : '';
                    } else {
                        this.jumlahZakat = this.hitungZakatPerusahaanIndustri() ? this.formatRupiah(this.hitungZakatPerusahaanIndustri().toString()) : '';
                    }
                }
                if (this.jenisZakat == 'perdagangan') {
                    this.jumlahZakat = this.hitungZakatPerdagangan() ? this.formatRupiah(this.hitungZakatPerdagangan().toString()) : '';
                }
                if (this.jenisZakat == 'emas_perak') {
                    this.jumlahZakat = this.hitungZakatEmas() ? this.formatRupiah(this.hitungZakatEmas().toString()) : '';
                }
            },
            demaskValue(value) {
                let res = value.toString().replaceAll('$', '').replaceAll('.', '')
                return res;
            },
            formatRupiah(angka) {
                var number_string = angka.replace(/[^,\d]/g, '').toString(),
                    split = number_string.split(','),
                    sisa = split[0].length % 3,
                    rupiah = split[0].substr(0, sisa),
                    ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                // tambahkan titik jika yang di input sudah menjadi angka ribuan
                if (ribuan) {
                    separator = sisa ? '.' : '';
                    rupiah += separator + ribuan.join('.');
                }

                rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
                return rupiah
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
</script>
@endpush