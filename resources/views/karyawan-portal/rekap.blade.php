@extends('karyawan-portal.layouts.app')
@section('title', 'Rekap Slip Bulanan')

@section('content')
@php
    $totalPenghasilan = $slips->sum('total_penghasilan');
    $totalPotongan = $slips->sum('total_potongan');
    $totalDiterima = $slips->sum('gaji_diterima');
@endphp

<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <a href="{{ route('portal.dashboard') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 transition hover:text-amber-700">
            <i class="fa fa-arrow-left"></i> Kembali ke Slip Gaji
        </a>
        <p class="mt-2 text-sm text-gray-500">Ringkasan penerimaan gaji per bulan.</p>
    </div>
    <a href="{{ route('portal.slip.recap.download') }}"
       class="inline-flex items-center gap-2 rounded-lg bg-amber-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition-all hover:-translate-y-0.5 hover:bg-amber-700 hover:shadow-md">
        <i class="fa fa-file-pdf"></i> Download PDF
    </a>
</div>

<div class="grid grid-cols-1 gap-3 mb-6 md:grid-cols-3">
    <div class="rounded-xl border border-amber-100 bg-white p-4 shadow-sm">
        <p class="text-xs text-gray-400">Periode Tersedia</p>
        <p class="mt-1 text-2xl font-bold text-gray-800">{{ $slips->count() }}</p>
    </div>
    <div class="rounded-xl border border-amber-100 bg-white p-4 shadow-sm">
        <p class="text-xs text-gray-400">Total Penghasilan</p>
        <p class="mt-1 text-lg font-bold text-gray-800">Rp {{ number_format($totalPenghasilan, 0, ',', '.') }}</p>
    </div>
    <div class="rounded-xl border border-amber-100 bg-white p-4 shadow-sm">
        <p class="text-xs text-gray-400">Total Gaji Diterima</p>
        <p class="mt-1 text-lg font-bold text-amber-700">Rp {{ number_format($totalDiterima, 0, ',', '.') }}</p>
    </div>
</div>

<div class="overflow-hidden rounded-xl border border-amber-100 bg-white shadow-sm">
    <div class="flex items-center gap-3 border-b border-amber-100 bg-amber-50 px-5 py-4">
        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-100 text-amber-700"><i class="fa fa-book"></i></span>
        <div>
            <h3 class="text-sm font-semibold text-gray-800">Mutasi Gaji</h3>
            <p class="text-xs text-gray-500">{{ $karyawan->nama }} - {{ $karyawan->nip }}</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[680px] text-sm">
            <thead class="border-b border-amber-100 text-left text-xs uppercase tracking-wide text-amber-700">
                <tr>
                    <th class="px-5 py-3 font-medium">No.</th>
                    <th class="px-5 py-3 font-medium">Periode</th>
                    <th class="px-5 py-3 text-right font-medium">Penghasilan</th>
                    <th class="px-5 py-3 text-right font-medium">Potongan</th>
                    <th class="px-5 py-3 text-right font-medium">Gaji Diterima</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($slips as $slip)
                <tr class="transition-colors hover:bg-amber-50/60">
                    <td class="px-5 py-4 text-gray-400">{{ $loop->iteration }}</td>
                    <td class="px-5 py-4">
                        <p class="font-medium text-gray-800">{{ $slip->periode->bulan }} {{ $slip->periode->tahun }}</p>
                        <p class="mt-0.5 text-xs text-gray-400">Penerimaan gaji</p>
                    </td>
                    <td class="px-5 py-4 text-right text-gray-600">Rp {{ number_format($slip->total_penghasilan, 0, ',', '.') }}</td>
                    <td class="px-5 py-4 text-right text-red-500">- Rp {{ number_format($slip->total_potongan, 0, ',', '.') }}</td>
                    <td class="px-5 py-4 text-right font-semibold text-amber-700">Rp {{ number_format($slip->gaji_diterima, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-12 text-center text-gray-400">
                        <i class="fa fa-inbox mb-3 block text-3xl"></i>
                        Belum ada slip gaji yang dapat direkap.
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if($slips->isNotEmpty())
            <tfoot class="border-t-2 border-amber-200 bg-amber-50">
                <tr>
                    <td colspan="2" class="px-5 py-4 font-semibold text-gray-700">Total</td>
                    <td class="px-5 py-4 text-right font-semibold text-gray-700">Rp {{ number_format($totalPenghasilan, 0, ',', '.') }}</td>
                    <td class="px-5 py-4 text-right font-semibold text-red-600">- Rp {{ number_format($totalPotongan, 0, ',', '.') }}</td>
                    <td class="px-5 py-4 text-right font-bold text-amber-700">Rp {{ number_format($totalDiterima, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
