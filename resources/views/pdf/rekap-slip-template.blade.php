<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; color: #374151; font-size: 10px; margin: 28px; }
        .company { color: #92400e; font-size: 15px; font-weight: bold; }
        .subtitle { color: #6b7280; margin-top: 3px; }
        .header { border-bottom: 2px solid #d97706; padding-bottom: 14px; }
        .title { font-size: 16px; font-weight: bold; margin: 20px 0 6px; color: #1f2937; }
        .info { width: 100%; border-collapse: collapse; margin: 14px 0 18px; }
        .info td { padding: 5px 8px; background: #fffbeb; border: 1px solid #fde68a; }
        table.recap { width: 100%; border-collapse: collapse; }
        table.recap th { background: #fef3c7; color: #92400e; font-size: 9px; padding: 9px 8px; text-align: left; }
        table.recap td { border-bottom: 1px solid #f3f4f6; padding: 10px 8px; }
        .right { text-align: right; }
        .red { color: #dc2626; }
        .amber { color: #b45309; font-weight: bold; }
        .total td { background: #fffbeb; border-top: 2px solid #f59e0b; font-weight: bold; }
        .footer { color: #9ca3af; border-top: 1px solid #e5e7eb; font-size: 8px; margin-top: 20px; padding-top: 8px; }
    </style>
</head>
<body>
@php
    $totalPenghasilan = $slips->sum('total_penghasilan');
    $totalPotongan = $slips->sum('total_potongan');
    $totalDiterima = $slips->sum('gaji_diterima');
@endphp
<div class="header">
    <div class="company">PT Walet Abdillah Jabli</div>
    <div class="subtitle">Rekap penerimaan gaji karyawan</div>
</div>

<div class="title">REKAP SLIP GAJI BULANAN</div>
<table class="info">
    <tr>
        <td width="18%">Nama</td><td width="32%"><strong>{{ $karyawan->nama }}</strong></td>
        <td width="18%">NIP</td><td width="32%"><strong>{{ $karyawan->nip }}</strong></td>
    </tr>
    <tr>
        <td>Jabatan</td><td>{{ $karyawan->jabatan }}</td>
        <td>Departemen</td><td>{{ $karyawan->departemen }}</td>
    </tr>
</table>

<table class="recap">
    <thead>
        <tr>
            <th width="7%">NO.</th>
            <th width="28%">PERIODE</th>
            <th width="22%" class="right">PENGHASILAN</th>
            <th width="20%" class="right">POTONGAN</th>
            <th width="23%" class="right">GAJI DITERIMA</th>
        </tr>
    </thead>
    <tbody>
        @forelse($slips as $slip)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $slip->periode->bulan }} {{ $slip->periode->tahun }}</td>
            <td class="right">Rp {{ number_format($slip->total_penghasilan, 0, ',', '.') }}</td>
            <td class="right red">Rp {{ number_format($slip->total_potongan, 0, ',', '.') }}</td>
            <td class="right amber">Rp {{ number_format($slip->gaji_diterima, 0, ',', '.') }}</td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center; padding:20px;">Belum ada slip gaji yang dapat direkap.</td></tr>
        @endforelse
    </tbody>
    @if($slips->isNotEmpty())
    <tfoot class="total">
        <tr>
            <td colspan="2">TOTAL</td>
            <td class="right">Rp {{ number_format($totalPenghasilan, 0, ',', '.') }}</td>
            <td class="right red">Rp {{ number_format($totalPotongan, 0, ',', '.') }}</td>
            <td class="right amber">Rp {{ number_format($totalDiterima, 0, ',', '.') }}</td>
        </tr>
    </tfoot>
    @endif
</table>

<div class="footer">Dokumen ini dibuat secara otomatis dari Portal Karyawan PT Walet Abdillah Jabli.</div>
</body>
</html>
