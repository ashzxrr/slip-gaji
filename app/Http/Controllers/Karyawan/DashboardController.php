<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\SlipGaji;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function index()
    {
        $karyawan = session_karyawan();
        $slips = SlipGaji::where('karyawan_id', $karyawan->id)
            ->approved()
            ->with('periode')
            ->latest()
            ->get();

        return view('karyawan-portal.dashboard', compact('karyawan', 'slips'));
    }

    public function downloadSlip(SlipGaji $slip)
    {
        $karyawan = session_karyawan();

        // Pastikan slip milik karyawan yang login
        if ($slip->karyawan_id !== $karyawan->id || $slip->status !== 'approved') {
            abort(403);
        }

        $slip->load('karyawan', 'periode');
        $pdf = Pdf::loadView('pdf.slip-template', compact('slip'))
            ->setPaper('a4', 'portrait');

        $namaFormatted = str_replace(' ', '', $slip->karyawan->nama);
        $filename = 'Slip-'.$namaFormatted.'-'.$slip->karyawan->nip.'.pdf';

        return $pdf->download($filename);
    }

    public function recap()
    {
        $karyawan = session_karyawan();
        $slips = $this->approvedSlips($karyawan->id);

        return view('karyawan-portal.rekap', compact('karyawan', 'slips'));
    }

    public function downloadRecap()
    {
        $karyawan = session_karyawan();
        $slips = $this->approvedSlips($karyawan->id);

        $pdf = Pdf::loadView('pdf.rekap-slip-template', compact('karyawan', 'slips'))
            ->setPaper('a4', 'portrait');

        $namaFormatted = str_replace(' ', '', $karyawan->nama);

        return $pdf->download("Rekap-Slip-{$namaFormatted}-{$karyawan->nip}.pdf");
    }

    private function approvedSlips(int $karyawanId)
    {
        return SlipGaji::where('karyawan_id', $karyawanId)
            ->approved()
            ->with('periode')
            ->latest()
            ->get();
    }
}
