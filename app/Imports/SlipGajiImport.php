<?php

namespace App\Imports;

use App\Models\GajiPeriode;
use App\Models\Karyawan;
use App\Models\SlipGaji;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SlipGajiImport implements ToCollection, WithHeadingRow
{
    /**
     * @var array<string, string>
     */
    private const HEADER_FIELDS = [
        'nip' => 'nip',
        'nipkaryawan' => 'nip',
        'noindukpegawai' => 'nip',
        'nomorindukpegawai' => 'nip',
        'gajipokok' => 'gaji_pokok',
        'tunjjabatan' => 'tunj_jabatan',
        'tunjanganjabatan' => 'tunj_jabatan',
        'tunjmasakerja' => 'tunj_masa_kerja',
        'tunjanganmasakerja' => 'tunj_masa_kerja',
        'tunjkomunikasi' => 'tunj_komunikasi',
        'tunjangankomunikasi' => 'tunj_komunikasi',
        'tunjtransportasi' => 'tunj_transportasi',
        'tunjangantransportasi' => 'tunj_transportasi',
        'tunjperformance' => 'tunj_performance',
        'tunjanganperformance' => 'tunj_performance',
        'tunjtambahan' => 'tunj_tambahan',
        'tunjangantambahan' => 'tunj_tambahan',
        'overtime' => 'overtime',
        'lembur' => 'overtime',
        'pph21' => 'pph21',
        'bpjskesehatan' => 'bpjs_kesehatan',
        'bpjsketenagakerjaan' => 'bpjs_ketenagakerjaan',
        'potonganlain' => 'potongan_lain',
        'pinjaman' => 'pinjaman',
    ];

    /**
     * @var list<string>
     */
    public array $skipped = [];

    public int $imported = 0;

    public bool $hasNipColumn = false;

    public function __construct(private readonly GajiPeriode $periode) {}

    public function collection(Collection $rows): void
    {
        $karyawanByNip = Karyawan::query()
            ->get()
            ->keyBy(fn (Karyawan $karyawan): string => strtoupper(trim($karyawan->nip)));

        foreach ($rows as $row) {
            $values = $this->mapRow($row instanceof Collection ? $row->all() : (array) $row);
            $this->hasNipColumn = $this->hasNipColumn || array_key_exists('nip', $values);
            $nip = trim((string) ($values['nip'] ?? ''));

            if ($nip === '') {
                continue;
            }

            $karyawan = $karyawanByNip->get(strtoupper($nip));
            if (! $karyawan) {
                $this->skipped[] = $nip;

                continue;
            }

            unset($values['nip']);

            $slip = SlipGaji::firstOrNew([
                'periode_id' => $this->periode->id,
                'karyawan_id' => $karyawan->id,
            ]);

            $slip->fill($values);
            if (! $slip->exists) {
                $slip->status = 'draft';
            }
            $slip->save();

            $this->imported++;
        }
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, int|string>
     */
    private function mapRow(array $row): array
    {
        $values = [];

        foreach ($row as $header => $value) {
            $field = self::HEADER_FIELDS[$this->normalizeHeader((string) $header)] ?? null;
            if ($field === null) {
                continue;
            }

            $values[$field] = $field === 'nip'
                ? trim((string) $value)
                : $this->normalizeAmount($value);
        }

        return $values;
    }

    private function normalizeHeader(string $header): string
    {
        return preg_replace('/[^a-z0-9]+/', '', strtolower(trim($header))) ?? '';
    }

    private function normalizeAmount(mixed $value): int
    {
        if (! is_numeric($value)) {
            return 0;
        }

        return max(0, (int) $value);
    }
}
