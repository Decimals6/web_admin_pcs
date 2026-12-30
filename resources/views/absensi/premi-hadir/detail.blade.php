@php
    $hasPremiBiasa = ($hasMasterPremiTetap ?? false)
        || $absensi->premiHadirs->contains(fn($p) => $p->nominal_premi_harian > 0 && !$p->user?->is_training);
    $hasGajiTraining = $absensi->premiHadirs->contains(fn($p) => $p->nominal_premi_harian > 0 && $p->user?->is_training);
@endphp

@if($hasPremiBiasa)
    <a href="{{ route('absensi.premi.print', ['id' => $absensi->id, 'jenis' => 'premi']) }}" target="_blank" class="btn btn-primary">
        Print Premi
    </a>
@endif
@if($hasGajiTraining)
    <a href="{{ route('absensi.premi.print', ['id' => $absensi->id, 'jenis' => 'gaji']) }}" target="_blank" class="btn btn-warning">
        Print Gaji (Training)
    </a>
@endif
@if(!$hasPremiBiasa && !$hasGajiTraining)
    <a href="{{ route('absensi.premi.print', $absensi->id) }}" target="_blank" class="btn btn-primary">
        Print premi
    </a>
@endif
<a href="{{ route('absensi.sewa.print', $absensi->id) }}" target="_blank" class="btn btn-primary">
    Print Sewa
</a>
<h5>
    Periode: {{ $absensi->tanggal_mulai }}
    s/d
    {{ $absensi->tanggal_akhir }}
</h5>   

<table class="table table-bordered table-sm mt-3">
    <thead class="thead-light">
        <tr>
            <th>Karyawan</th>
            <th class="text-center">Hadir</th>
            <th class="text-right">sub Premi</th>
            <th class="text-right">sub Sewa</th>
            <th class="text-right">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($absensi->premiHadirs as $p)
        <tr>
            <td>
                {{ $p->user->name }}
                @if($p->user->is_training)
                    <span class="badge badge-warning ml-1">Training</span>
                @endif
            </td>
            <td class="text-center">{{ $p->total_hadir }}</td>
            <td class="text-right">
                Rp {{ number_format($p->subtotal_premi,0,',','.') }}
            </td>
            <td class="text-right">
                Rp {{ number_format($p->subtotal_sewa,0,',','.') }}
            </td>
            <td class="text-right font-weight-bold">
                Rp {{ number_format($p->total_keseluruhan,0,',','.') }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>