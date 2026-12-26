@extends('layout-3')

@section('namaMenu')
    {{ $namaMenu }}
@endsection

@section('breadcrumb')
@parent
{{ $namaMenu }}
@endsection

@section('content')
    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 bg-white">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="border-b px-4 py-2">No</th>
                    <th class="border-b px-4 py-2">Nama Product</th>
                    <th class="border-b px-4 py-2">Stok</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $i => $p)
                    <tr>
                        <td class="border-b px-4 py-2">{{ $i + 1 }}</td>
                        <td class="border-b px-4 py-2">{{ $p['nama'] }}</td>
                        <td class="border-b px-4 py-2">
                            @if($p['stok'] > 0)
                                {{ $p['stok'] }}
                            @else
                                <b class="text-red-600">Stok Habis</b>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection