@extends('layouts.layout_page')

@section('title', 'Laporan BAZNAS')

@section('content')
<h1 class="text-xl lg:text-3xl text-hitambaznas font-semibold text-center mb-10">Laporan BAZNAS</h1>
<div class="text-sm lg:text-base text-hitambaznas font-light mb-10">

</div>
<div class="row mt-4">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6 class="text-sm lg:text-base text-hitambaznas font-semibold mb-6">Data Laporan</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="relative overflow-x-auto">
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3">
                                    Laporan
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Jenis
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Tanggal
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data as $item)
                            <tr class="bg-white border-b ">
                                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                    {{ $item->name }}
                                </th>
                                <td class="px-6 py-4">
                                    {{ \App\Models\Report::types()[$item->type] }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $item->date }}
                                </td>
                                <td class="px-6 py-4">
                                    <a target="_blank" href="{{ asset('storage/report/' . $item->url) }}" class="text-xs lg:text-sm px-2.5 py-1 bg-hijaubaznas text-white rounded"><i class="fas fa-download"></i> Download</a>
                                </td>
                            </tr>
                            @empty
                            <tr class="bg-white border-b ">
                                <td colspan="4" class="px-6 py-4 text-center">
                                    Belum ada data
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection