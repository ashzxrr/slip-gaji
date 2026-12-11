<?php

namespace Tests\Feature;

use App\Models\AdminOtpCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdmincDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_adminc_login_verification_redirects_to_employee_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'adminc']);
        AdminOtpCode::create([
            'user_id' => $user->id,
            'code' => '123456',
            'expires_at' => now()->addMinutes(5),
        ]);

        $response = $this->withSession(['admin_otp_user_id' => $user->id])
            ->post(route('admin.otp.verify'), ['code' => '123456']);

        $response->assertRedirect(route('adminc.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_adminc_can_manage_employees_without_access_to_payroll(): void
    {
        $user = User::factory()->create(['role' => 'adminc']);
        $this->actingAs($user);

        $this->get(route('adminc.dashboard'))
            ->assertRedirect(route('adminc.karyawan.index'));

        $this->get(route('adminc.karyawan.index'))
            ->assertOk()
            ->assertSee('Tambah Karyawan')
            ->assertSee('Kirim Kredensial ke Semua')
            ->assertSee('melalui email')
            ->assertDontSee('via WhatsApp')
            ->assertDontSee('Periode & Slip Gaji');

        $this->post(route('adminc.karyawan.store'), [
            'nama' => 'Karyawan Tes',
            'nip' => 'TEST-001',
            'jabatan' => 'Operator',
            'departemen' => 'Produksi',
            'no_whatsapp' => '628123456789',
            'aktif' => '1',
        ])->assertRedirect(route('adminc.karyawan.index'));

        $this->assertDatabaseHas('karyawan', ['nip' => 'TEST-001']);
        $this->get('/periode')->assertForbidden();
    }

    public function test_main_admin_cannot_access_adminc_dashboard(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('karyawan.index'))
            ->assertOk();

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('adminc.karyawan.index'))
            ->assertForbidden();
    }
}
