@extends('layouts.admin')

@section('content')
    <div class="container">
        <h4>Edit Voucher Reimburse</h4>

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('petty_cash.voucher.update', $voucher->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- HEADER --}}
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row g-3">

                        <div class="col-md-3">
                            <label>No Voucher</label>
                            <input type="text" name="no" class="form-control" value="{{ old('no', $voucher->no) }}" required>
                        </div>

                        <div class="col-md-3">
                            <label>Tanggal Dokumentasi</label>
                            <input type="date" name="created_at" class="form-control"
                                value="{{ old('created_at', \Carbon\Carbon::parse($voucher->created_at)->format('Y-m-d')) }}" required>
                        </div>

                        <div class="col-md-2">
                            <label>Tanggal Mulai</label>
                            <input type="date" name="tgl_mulai" id="tgl_mulai" class="form-control"
                                value="{{ old('tgl_mulai', \Carbon\Carbon::parse($voucher->tgl_mulai)->format('Y-m-d')) }}" required>
                        </div>

                        <div class="col-md-2">
                            <label>Tanggal Akhir</label>
                            <input type="date" name="tgl_akhir" id="tgl_akhir" class="form-control"
                                value="{{ old('tgl_akhir', \Carbon\Carbon::parse($voucher->tgl_akhir)->format('Y-m-d')) }}" required>
                        </div>

                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-primary w-100" onclick="loadKas()">
                                Ambil Data Kas
                            </button>
                        </div>

                    </div>
                </div>
            </div>

            {{-- TABLE --}}
            <div class="card">
                <div class="card-body">
                    <h5>Daftar Kas</h5>

                    <table class="table table-bordered" id="kasTable">
                        <thead>
                            <tr>
                                <th>Pilih</th>
                                <th>Tanggal</th>
                                <th>No Transaksi</th>
                                <th>Keterangan</th>
                                <th class="text-end">Debit</th>
                                <th class="text-end">Kredit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kasList as $row)
                                <tr>
                                    <td>
                                        <input type="checkbox" name="kas_ids[]" value="{{ $row->id }}"
                                            {{ in_array($row->id, old('kas_ids', $selectedKasIds)) ? 'checked' : '' }}>
                                    </td>
                                    <td>{{ $row->tanggal }}</td>
                                    <td>{{ $row->no_transaksi }}</td>
                                    <td>{{ $row->keterangan }}</td>
                                    <td class="text-end">{{ number_format($row->debit, 0, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($row->kredit, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada data kas pada rentang tanggal ini</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-success">Update Voucher</button>
                    <a href="{{ route('petty_cash.voucher.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </form>
    </div>

    <script>
        const voucherId = {{ $voucher->id }};
        const currentlySelectedIds = new Set(@json(old('kas_ids', $selectedKasIds)).map(Number));

        function loadKas() {
            let tglMulai = document.getElementById('tgl_mulai').value;
            let tglAkhir = document.getElementById('tgl_akhir').value;

            if (!tglMulai || !tglAkhir) {
                alert('Isi tanggal dulu!');
                return;
            }

            // Simpan pilihan checkbox yang sedang dicentang sebelum reload tabel
            document.querySelectorAll('#kasTable tbody input[name="kas_ids[]"]').forEach(cb => {
                if (cb.checked) {
                    currentlySelectedIds.add(Number(cb.value));
                } else {
                    currentlySelectedIds.delete(Number(cb.value));
                }
            });

            fetch(`/kas/get-by-date?tgl_mulai=${tglMulai}&tgl_akhir=${tglAkhir}&voucher_id=${voucherId}`)
                .then(res => res.json())
                .then(data => {
                    let tbody = document.querySelector('#kasTable tbody');
                    tbody.innerHTML = '';

                    if (data.length === 0) {
                        tbody.innerHTML = `<tr><td colspan="6" class="text-center">Tidak ada data</td></tr>`;
                        return;
                    }

                    data.forEach(row => {
                        const isChecked = currentlySelectedIds.has(Number(row.id)) ? 'checked' : '';
                        tbody.innerHTML += `
                        <tr>
                            <td>
                                <input type="checkbox" name="kas_ids[]" value="${row.id}" ${isChecked}>
                            </td>
                            <td>${row.tanggal}</td>
                            <td>${row.no_transaksi}</td>
                            <td>${row.keterangan}</td>
                            <td class="text-end">${parseInt(row.debit).toLocaleString('id-ID')}</td>
                            <td class="text-end">${parseInt(row.kredit).toLocaleString('id-ID')}</td>
                        </tr>
                    `;
                    });
                })
                .catch(err => console.log(err));
        }
    </script>
@endsection
