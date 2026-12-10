<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GajiPeriode extends Model
{
    protected $table = 'gaji_periode';
    protected $fillable = ['bulan', 'tahun', 'status'];

    public function slipGaji()
    {
        return $this->hasMany(SlipGaji::class, 'periode_id');
    }

    public function getLabelAttribute(): string
    {
        return $this->bulan . ' ' . $this->tahun;
    }

    /**
     * Set status periode berdasarkan persentase slip yang telah disetujui.
     * Tepat 80% tetap draft; periode dipublikasikan bila nilainya lebih dari 80%.
     */
    public function syncStatusFromSlips(): void
    {
        $totalSlip = $this->slipGaji()->count();
        $approvedSlip = $this->slipGaji()->approved()->count();

        $status = $totalSlip > 0 && ($approvedSlip * 100) > ($totalSlip * 80)
            ? 'published'
            : 'draft';

        if ($this->status !== $status) {
            $this->update(['status' => $status]);
        }
    }
}
