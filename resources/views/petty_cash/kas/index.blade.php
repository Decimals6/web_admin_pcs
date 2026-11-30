@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between">
            <h4>Petty Cash & Pengeluaran Kantor</h4>
            <a href="{{ route('petty_cash.kas.create') }}" class="btn btn-primary mb-3">
                + Tambah Transaksi
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <table class="table table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>Tanggal</th>
                    <th>No Transaksi</th>
                    <th>Keterangan</th>
                    <th>Jenis Kas</th>
                    <th class="text-end">Debit</th>
                    <th class="text-end">Kredit</th>
                    <th class="text-end">Saldo</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $row)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') }}</td>
                        <td>{{ $row->no_transaksi }}</td>
                        <td>{{ $row->keterangan }}</td>
                        <td>
                            <span class="badge {{ $row->jenis == 'petty_cash' ? 'bg-info' : 'bg-primary' }}">
                                {{ $row->jenis == 'petty_cash' ? 'Petty Cash' : 'Operasional' }}
                            </span>
                        </td>
                        <td class="text-end">{{ $row->debit ? number_format($row->debit) : '-' }}</td>
                        <td class="text-end">{{ $row->kredit ? number_format($row->kredit) : '-' }}</td>
                        <td class="text-end fw-bold">{{ number_format($row->saldo) }}</td>
                        <td class="text-center">
                            <a href="{{ route('petty_cash.kas.edit', $row->id) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>
                            @if(is_null($row->voucher_id))
                                <form action="{{ route('petty_cash.kas.destroy', $row->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus transaksi {{ $row->no_transaksi }}? Saldo setelahnya akan dihitung ulang.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            @else
                                <button type="button" class="btn btn-secondary btn-sm" disabled title="Sudah terikat Voucher">
                                    Hapus
                                </button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection