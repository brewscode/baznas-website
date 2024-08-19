@extends('layouts.layout_page')

@section('title', 'Laporan BAZNAS')

@section('content')
<h1 class="text-xl lg:text-3xl text-hitambaznas font-semibold text-center mb-10">Laporan BAZNAS</h1>
<div class="text-sm lg:text-base text-hitambaznas font-light mb-10">

</div>
<div class="row mt-4">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-2">
                <h6 class="text-sm lg:text-base text-hitambaznas font-semibold mb-6">Data Laporan</h6>
                <form action="" class="flex items-center gap-4">
                    <div class="flex items-center gap-4">
                        <label for="countries" class="block mb-2 text-xs lg:text-sm font-medium text-gray-900 whitespace-nowrap">Jenis Laporan</label>
                        <select id="countries" name="type" class="bg-gray-50 border border-gray-300 text-gray-900 text-xs lg:text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                            <option value="">Semua</option>
                            @foreach ($reportTypes as $key => $item)
                            <option value="{{ $key }}" @if (request()->get('type') == $key)
                                selected
                            @endif>{{ $item}}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="text-xs lg:text-sm bg-hijaubaznas text-white px-10 py-2.5 rounded-lg font-semibold text-center hover:bg-hitambaznas transition-all duration-500 shadow-lg">Search</button>
                </form>
            </div>
            <div class="card-body px-0 pt-2 pb-2">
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
                <div class="mt-6">
                    {{ $data->links('pagination::baznas') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection