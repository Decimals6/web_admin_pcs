<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid black;
            padding: 5px;
        }

        .no-border td {
            border: none;
        }

        .text-right {
            text-align: right;
        }

        .text-middle {
            text-align: center;
        }
    </style>
</head>

<body>
    @php
        $premiBiasa = $premiBiasa ?? $absensi->premiHadirs->filter(fn($p) => !$p->user?->is_training)->values();
        $premiTraining = $premiTraining ?? $absensi->premiHadirs->filter(fn($p) => (bool) $p->user?->is_training)->values();

        $sections = [];
        if ($premiBiasa->isNotEmpty()) {
            $sections[] = [
                'judul' => 'Premi Hadir',
                'labelHarian' => 'Premi/Hari',
                'items' => $premiBiasa,
            ];
        }
        if ($premiTraining->isNotEmpty()) {
            $sections[] = [
                'judul' => 'GAJI',
                'labelHarian' => 'Gaji/Hari',
                'items' => $premiTraining,
            ];
        }
    @endphp

    @forelse($sections as $sectionIndex => $section)
        @if($sectionIndex > 0)
            <div style="page-break-before: always;"></div>
        @endif

        <table class="no-border">
            <tr>
                <td width="60%">
                    <b>{{ config('company.nama') }}</b><br><br>
                    {{ $section['judul'] }}<br>
                    Periode : {{ $absensi->tanggal_mulai }} s/d {{ $absensi->tanggal_akhir }}<br>
                </td>
            </tr>
        </table>
        <br>
        <br>
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Nama Karyawan</th>
                    <th width="10%">{{ $section['labelHarian'] }}</th>
                    <th width="5%">Hari</th>
                    <th width="10%">Jumlah</th>
                    <th width="15%">Tanda Tangan</th>
                </tr>
            </thead>

            <tbody>
                @foreach($section['items'] as $i => $premi)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $premi->user->name }}</td>
                        <td class="text-end">{{ number_format($premi->nominal_premi_harian) }}</td>
                        <td class="text-center">{{ $premi->total_hadir }}</td>
                        <td class="text-end">{{ number_format($premi->subtotal_premi) }}</td>
                        <td></td>
                    </tr>
                @endforeach

                <tr>
                    <td colspan="4" class="text-end"><b>TOTAL</b></td>
                    <td colspan="2" class="text-end">
                        <b>Rp {{ number_format($section['items']->sum('subtotal_premi')) }}</b>
                    </td>
                </tr>
            </tbody>
        </table>

        <br>

        <table class="no-border" width="100%" style="margin-top:20px;">
            <tr>
                <td width="50%" style="text-align:left;">
                    DIBUAT OLEH,
                </td>

                <td width="50%" style="text-align:right;">
                    MENGETAHUI,
                </td>
            </tr>

            <tr>
                <td style="height:80px;"></td>
                <td></td>
            </tr>

            <tr>
                <td style="text-align:left;">
                    <b>YULIATI</b>
                </td>

                <td style="text-align:right;">
                    <b>TRI TJAHYONO</b>
                </td>
            </tr>
        </table>
    @empty
        <p>Tidak ada data premi atau gaji untuk dicetak.</p>
    @endforelse

</body>

</html>