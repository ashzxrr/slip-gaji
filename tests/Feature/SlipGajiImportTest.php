<?php

namespace Tests\Feature;

use App\Imports\SlipGajiImport;
use App\Models\GajiPeriode;
use App\Models\Karyawan;
use App\Models\SlipGaji;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class SlipGajiImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_imports_allowed_headers_and_skips_unknown_nips(): void
    {
        $periode = GajiPeriode::create(['bulan' => 10, 'tahun' => 2026]);
        $karyawan = Karyawan::create([
            'nama' => 'Budi',
            'nip' => 'KRY001',
            'jabatan' => 'Staff',
            'departemen' => 'HR',
            'no_whatsapp' => '08123456789',
        ]);

        $import = new SlipGajiImport($periode);
        $import->collection(new Collection([
            [
                'nip' => 'KRY001',
                'gaji pokok' => 5000000,
                'tunj.jabatan' => 250000,
                'kolom tidak dikenal' => 123456,
            ],
            ['nip' => 'TIDAKADA', 'gaji_pokok' => 4500000],
        ]));

        $this->assertSame(1, $import->imported);
        $this->assertSame(['TIDAKADA'], $import->skipped);
        $this->assertDatabaseHas('slip_gaji', [
            'periode_id' => $periode->id,
            'karyawan_id' => $karyawan->id,
            'gaji_pokok' => 5000000,
            'tunj_jabatan' => 250000,
            'status' => 'draft',
        ]);
        $this->assertSame(1, SlipGaji::count());
    }

    public function test_it_updates_an_existing_slip_without_changing_its_status(): void
    {
        $periode = GajiPeriode::create(['bulan' => 10, 'tahun' => 2026]);
        $karyawan = Karyawan::create([
            'nama' => 'Budi',
            'nip' => 'KRY001',
            'jabatan' => 'Staff',
            'departemen' => 'HR',
            'no_whatsapp' => '08123456789',
        ]);
        $slip = SlipGaji::create([
            'periode_id' => $periode->id,
            'karyawan_id' => $karyawan->id,
            'gaji_pokok' => 1000000,
            'status' => 'approved',
        ]);

        $import = new SlipGajiImport($periode);
        $import->collection(new Collection([
            ['nip' => 'KRY001', 'gaji_pokok' => 5500000],
        ]));

        $this->assertSame(1, $import->imported);
        $this->assertDatabaseHas('slip_gaji', [
            'id' => $slip->id,
            'gaji_pokok' => 5500000,
            'status' => 'approved',
        ]);
    }

    public function test_it_imports_a_spreadsheet_with_full_tunjangan_headings(): void
    {
        $periode = GajiPeriode::create(['bulan' => 10, 'tahun' => 2026]);
        $karyawan = Karyawan::create([
            'nama' => 'Budi',
            'nip' => 'KRY001',
            'jabatan' => 'Staff',
            'departemen' => 'HR',
            'no_whatsapp' => '08123456789',
        ]);
        $user = User::factory()->create();
        $file = $this->makeExcelFile(
            ['NIP Karyawan', 'Gaji Pokok', 'Tunjangan Jabatan'],
            [['KRY001', 5000000, 250000]],
        );

        $response = $this->actingAs($user)->post(route('periode.slip.upload', $periode), ['file' => $file]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('upload_success', '1 slip gaji berhasil diimpor.');
        $this->assertDatabaseHas('slip_gaji', [
            'periode_id' => $periode->id,
            'karyawan_id' => $karyawan->id,
            'gaji_pokok' => 5000000,
            'tunj_jabatan' => 250000,
            'status' => 'draft',
        ]);
    }

    public function test_it_reports_when_spreadsheet_has_no_recognized_nip_heading(): void
    {
        $periode = GajiPeriode::create(['bulan' => 10, 'tahun' => 2026]);
        $user = User::factory()->create();
        $file = $this->makeExcelFile(['Nama', 'Gaji Pokok'], [['Budi', 5000000]]);

        $response = $this->actingAs($user)->post(route('periode.slip.upload', $periode), ['file' => $file]);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Kolom NIP tidak ditemukan. Gunakan template atau pastikan file memiliki kolom NIP.');
        $this->assertDatabaseCount('slip_gaji', 0);
    }

    private function makeExcelFile(array $headings, array $rows): UploadedFile
    {
        $export = new class($headings, $rows) implements FromArray, WithHeadings
        {
            public function __construct(private array $columnHeadings, private array $dataRows) {}

            public function array(): array
            {
                return $this->dataRows;
            }

            public function headings(): array
            {
                return $this->columnHeadings;
            }
        };

        return UploadedFile::fake()->createWithContent(
            'gaji.xlsx',
            Excel::raw($export, ExcelWriter::XLSX),
        );
    }
}
