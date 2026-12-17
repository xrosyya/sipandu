<?php

namespace Tests\Feature;

use App\Mail\DnsReminderMail;
use App\Models\Application;
use App\Models\User;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_website_is_internal_to_admin_and_village_registration_is_disabled()
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(route('login'))
            ->assertSee('Rekap permintaan Desa')
            ->assertDontSee('/daftar');

        $this->get('/daftar')->assertNotFound();

        $villageUser = $this->makeVillageUser();
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('CAPTCHA: berapa hasil penjumlahan ini?');
        $captchaAnswer = $this->app['session.store']->get('login_captcha_answer');

        $this->post(route('login.store'), [
            'email' => $villageUser->email,
            'password' => 'password123',
            'captcha' => $captchaAnswer + 1,
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors('captcha');
        $this->assertGuest();

        $this->get(route('login'));
        $captchaAnswer = $this->app['session.store']->get('login_captcha_answer');
        $this->post(route('login.store'), [
            'email' => $villageUser->email,
            'password' => 'password123',
            'captcha' => $captchaAnswer,
        ])->assertRedirect('/')
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_password_creation_requires_uppercase_lowercase_number_and_symbol()
    {
        $this->artisan('sipandu:admin')
            ->expectsQuestion('Nama Admin', 'Admin Baru')
            ->expectsQuestion('Email Admin', 'admin@example.test')
            ->expectsQuestion('Kata sandi (minimal 8 karakter, huruf besar-kecil, angka, dan simbol)', 'weakpassword1')
            ->expectsQuestion('Ulangi kata sandi', 'weakpassword1')
            ->assertExitCode(1);

        $this->assertDatabaseCount('users', 0);

        $this->artisan('sipandu:admin')
            ->expectsQuestion('Nama Admin', 'Admin Baru')
            ->expectsQuestion('Email Admin', 'admin@example.test')
            ->expectsQuestion('Kata sandi (minimal 8 karakter, huruf besar-kecil, angka, dan simbol)', 'StrongPass1!')
            ->expectsQuestion('Ulangi kata sandi', 'StrongPass1!')
            ->expectsOutput('Akun Admin berhasil dibuat.')
            ->assertExitCode(0);

        $this->assertDatabaseHas('users', [
            'email' => 'admin@example.test',
            'role' => 'admin',
            'status' => 'approved',
        ]);
    }

    public function test_admin_can_login_with_the_correct_captcha()
    {
        $admin = $this->makeAdmin();
        $this->get(route('login'))->assertOk();
        $captchaAnswer = $this->app['session.store']->get('login_captcha_answer');

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password123',
            'captcha' => $captchaAnswer,
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_role_middleware_protects_admin_and_village_routes()
    {
        $this->get('/dashboard')->assertNotFound();
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $villageUser = $this->makeVillageUser();
        $this->actingAs($villageUser);
        $this->get('/dashboard')->assertNotFound();
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('applications.index'))->assertForbidden();

        $this->actingAs($this->makeAdmin());
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin Kominfo');
        $this->get('/dashboard')->assertNotFound();
    }

    public function test_logout_ends_the_authenticated_session()
    {
        $this->actingAs($this->makeAdmin());
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_admin_records_a_request_and_private_supporting_document()
    {
        Storage::fake('local');
        $admin = $this->makeAdmin();
        $village = Village::create([
            'name' => 'Sukamaju',
            'district' => 'Banjarnegara',
            'status' => 'approved',
        ]);

        $this->actingAs($admin)->get(route('admin.applications.create'))
            ->assertOk()
            ->assertSee('Permohonan SIDEKA-NG')
            ->assertSee('Menunggu persetujuan dari Komdigi/Pandi');

        $this->actingAs($admin)->post(route('admin.applications.store'), [
            'village_id' => $village->id,
            'request_date' => '2026-11-24',
            'service' => 'Transfer domain',
            'status' => 'Menunggu kelengkapan dokumen dari Desa',
            'update_expiry' => '1',
        ])->assertSessionHasErrors('requested_dns_expires_at');

        $this->post(route('admin.applications.store'), [
            'village_id' => $village->id,
            'request_date' => '2026-11-24',
            'service' => 'Transfer domain',
            'contact_description' => 'PIC: Budi, 08123456789',
            'reason' => 'Permintaan transfer domain resmi desa.',
            'status' => 'Menunggu kelengkapan dokumen dari Desa',
            'update_expiry' => '1',
            'requested_dns_expires_at' => '2027-10-05',
            'document' => UploadedFile::fake()->create('persyaratan.pdf', 100, 'application/pdf'),
        ])->assertRedirect();

        $application = Application::firstOrFail();
        $this->assertEquals($village->id, $application->village_id);
        $this->assertEquals($admin->id, $application->user_id);
        $this->assertSame('Menunggu kelengkapan dokumen dari Desa', $application->status);
        $this->assertTrue($application->update_expiry);
        $this->assertSame('2027-10-05', $application->requested_dns_expires_at->format('Y-m-d'));
        $this->assertNull($village->fresh()->dns_expires_at);
        Storage::disk('local')->assertExists($application->document_path);

        $this->actingAs($admin);
        $this->get(route('applications.index'))
            ->assertOk()
            ->assertSee('Transfer domain')
            ->assertSee('Status DNS')
            ->assertSee('Tanggal Expired')
            ->assertDontSee('Nama PIC')
            ->assertDontSee('No. HP PIC')
            ->assertDontSee('Update Expired');
        $this->get(route('applications.show', $application))
            ->assertOk()
            ->assertSee('Permintaan transfer domain resmi desa.')
            ->assertSee('Simpan Perubahan');
        $this->get(route('applications.document', $application))->assertOk();
    }

    public function test_admin_dashboard_shows_dns_expiry_reminders_and_dns_statuses()
    {
        $village = Village::create([
            'name' => 'Sukamaju',
            'district' => 'Banjarnegara',
            'dns' => 'sukamaju.desa.id',
            'dns_expires_at' => today()->addDays(30),
            'status' => 'approved',
        ]);

        $this->actingAs($this->makeAdmin())->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pengingat DNS')
            ->assertSee('sukamaju.desa.id');
        $this->assertSame('Aktif', $village->dnsStatus());
        $this->assertTrue($village->dnsExpiryNeedsAttention());
        $village->dns_expires_at = today()->subDays(34);
        $this->assertSame('Expired H+1 sampai dengan H+34', $village->dnsStatus());
        $village->dns_expires_at = today()->subDays(35);
        $this->assertSame('Suspend lebih dari H+34', $village->dnsStatus());
    }

    public function test_dns_expiry_reminder_email_sent_once()
    {
        Mail::fake();

        $admin = $this->makeAdmin();
        $village = Village::create([
            'name' => 'Gemuruh',
            'district' => 'Bawang',
            'dns' => 'gemuruh-banjarnegara.desa.id',
            'email' => 'pemdes-gemuruh@example.test',
            'dns_status' => 'Aktif',
            'dns_expires_at' => today()->addDays(20),
            'status' => 'approved',
        ]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Email pengingat terkirim');

        Mail::assertSent(DnsReminderMail::class, 1);
        Mail::assertSent(DnsReminderMail::class, function (DnsReminderMail $mail) use ($village, $admin) {
            return $mail->village->is($village)
                && $mail->hasTo('pemdes-gemuruh@example.test')
                && $mail->hasTo($admin->email);
        });

        $village->refresh();
        $this->assertNotNull($village->dns_reminder_sent_at);
        $this->assertSame(today()->addDays(20)->toDateString(), $village->dns_reminder_for_expires_at->toDateString());

        $this->get(route('admin.dashboard'))->assertOk();
        $this->artisan('dns:remind')->assertExitCode(0);
        Mail::assertSent(DnsReminderMail::class, 1);

        $this->put(route('admin.villages.update', $village), [
            'name' => 'Gemuruh',
            'district' => 'Bawang',
            'dns' => 'gemuruh-banjarnegara.desa.id',
            'email' => 'pemdes-gemuruh@example.test',
            'dns_status' => 'Aktif',
            'dns_expires_at' => today()->addDays(15)->toDateString(),
        ])->assertRedirect(route('admin.villages.index'));

        Mail::assertSent(DnsReminderMail::class, 2);

        Village::create([
            'name' => 'Luwung',
            'district' => 'Rakit',
            'dns' => 'luwung-banjarnegara.desa.id',
            'dns_status' => 'Aktif',
            'dns_expires_at' => today()->subDays(10),
            'status' => 'approved',
        ]);
        Village::create([
            'name' => 'Singamerta',
            'district' => 'Sigaluh',
            'dns' => 'singamerta-banjarnegara.desa.id',
            'dns_status' => 'Aktif',
            'dns_expires_at' => today()->subDays(40),
            'status' => 'approved',
        ]);

        $this->get(route('admin.villages.index'))
            ->assertOk()
            ->assertSee('Aktif (Pengingat H-30)')
            ->assertSee('Expired H+1 sampai dengan H+34')
            ->assertSee('Suspend lebih dari H+34');
    }

    public function test_admin_can_manage_villages_and_update_application_status()
    {
        $admin = $this->makeAdmin();
        $user = $this->makeVillageUser();
        $application = Application::create([
            'village_id' => $user->village_id,
            'user_id' => $admin->id,
            'reference' => 'PL-TEST-STATUS',
            'service' => 'DNS Baru',
            'reason' => 'Pengajuan DNS.',
        ]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Tinjau')
            ->assertSee(route('applications.show', $application));
        $this->get(route('applications.show', $application))
            ->assertOk()
            ->assertSee('Simpan Perubahan')
            ->assertSee('Keputusan Pengajuan');

        $this->actingAs($admin)->post(route('admin.villages.store'), [
            'name' => 'Desa Baru',
            'district' => 'Batur',
            'dns' => 'desabaru.desa.id',
            'dns_expires_at' => '2027-12-31',
        ])->assertRedirect(route('admin.villages.index'));

        $village = Village::where('dns', 'desabaru.desa.id')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.villages.index'))->assertOk()->assertSee('Desa Baru');
        $this->put(route('admin.villages.update', $village), [
            'name' => 'Desa Baru Updated',
            'district' => 'Batur',
            'dns' => 'desabaru.desa.id',
            'dns_expires_at' => '2028-12-31',
        ])->assertRedirect(route('admin.villages.index'));
        $this->assertDatabaseHas('villages', ['id' => $village->id, 'name' => 'Desa Baru Updated']);

        $this->patch(route('admin.applications.update', $application), [
            'status' => 'Selesai',
            'admin_note' => 'Dokumen lengkap.',
        ])->assertRedirect();
        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status' => 'Selesai',
            'admin_note' => 'Dokumen lengkap.',
        ]);
        $this->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('Transfer domain')
            ->assertSee('1 Bulanan')
            ->assertSee('6 Bulan')
            ->assertSee('12 Bulan')
            ->assertSee('Status DNS')
            ->assertSee('Tanggal Expired')
            ->assertSee('Jenis Layanan')
            ->assertSee('Status Layanan')
            ->assertSee('Export Excel');

        $this->get(route('admin.reports.export.excel', ['period' => '6m']))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.ms-excel; charset=UTF-8')
            ->assertSee('DNS Baru', false)
            ->assertSee('Status DNS', false)
            ->assertSee('Status Layanan', false);

        $this->get(route('admin.templates.index'))
            ->assertOk()
            ->assertSee('Permohonan domain Baru')
            ->assertSee('Permintaan SIDEKA-NG')
            ->assertSee('Permintaan SID');

        $this->get(route('applications.index'))
            ->assertOk()
            ->assertSeeInOrder([
                '<th scope="col">Tanggal</th>',
                '<th scope="col">DNS</th>',
                '<th scope="col">Status DNS</th>',
                '<th scope="col">Tanggal Expired</th>',
                '<th scope="col">Jenis Layanan</th>',
                '<th scope="col">Status Layanan</th>',
                '<th scope="col">Aksi</th>',
            ], false)
            ->assertDontSee('<th scope="col">No</th>', false)
            ->assertDontSee('<th scope="col">Desa</th>', false)
            ->assertDontSee('<th scope="col">Nama PIC</th>', false)
            ->assertDontSee('<th scope="col">No. HP PIC</th>', false)
            ->assertDontSee('<th scope="col">Deskripsi</th>', false)
            ->assertDontSee('<th scope="col">Update Expired</th>', false)
            ->assertDontSee('<th scope="col">Dokumen</th>', false);

        $this->get(route('admin.applications.create'))
            ->assertOk()
            ->assertSee('Permohonan SIDEKA-NG')
            ->assertSee('Permohonan SID')
            ->assertSee('Menunggu pembayaran')
            ->assertSee('Nama PIC')
            ->assertSee('No. HP PIC')
            ->assertSee('Deskripsi Permohonan')
            ->assertSee('Apakah ada update tanggal expired?');
    }

    public function test_waiting_for_payment_status_is_only_available_for_domain_services()
    {
        $admin = $this->makeAdmin();
        $village = Village::create([
            'name' => 'Gemuruh',
            'district' => 'Bawang',
            'dns' => 'gemuruh-banjarnegara.desa.id',
            'dns_status' => 'Aktif',
            'status' => 'approved',
        ]);

        $this->actingAs($admin);

        foreach (['Transfer domain', 'Pembuatan Domain', 'Perpanjangan Domain', 'Update NS'] as $domainService) {
            $this->post(route('admin.applications.store'), [
                'village_id' => $village->id,
                'request_date' => '2026-12-01',
                'service' => $domainService,
                'pic_name' => 'Budi Santoso',
                'pic_phone' => '081234567890',
                'reason' => 'Pengajuan '.$domainService,
                'status' => 'Menunggu pembayaran',
            ])->assertRedirect();

            $this->assertDatabaseHas('applications', [
                'village_id' => $village->id,
                'service' => $domainService,
                'pic_name' => 'Budi Santoso',
                'pic_phone' => '081234567890',
                'status' => 'Menunggu pembayaran',
            ]);
        }

        foreach (['Permohonan SIDEKA-NG', 'Permohonan SID'] as $otherService) {
            $this->post(route('admin.applications.store'), [
                'village_id' => $village->id,
                'request_date' => '2026-12-01',
                'service' => $otherService,
                'status' => 'Menunggu pembayaran',
            ])->assertSessionHasErrors('status');
        }

        $sidApplication = Application::create([
            'village_id' => $village->id,
            'user_id' => $admin->id,
            'reference' => 'PL-SID-TEST',
            'service' => 'Permohonan SID',
            'reason' => 'Permohonan SID desa.',
        ]);

        $this->get(route('applications.show', $sidApplication))
            ->assertOk()
            ->assertDontSee('Menunggu pembayaran');

        $this->patch(route('admin.applications.update', $sidApplication), [
            'status' => 'Menunggu pembayaran',
        ])->assertSessionHasErrors('status');

        $domainApplication = Application::where('service', 'Transfer domain')->firstOrFail();
        $this->get(route('applications.show', $domainApplication))
            ->assertOk()
            ->assertSee('Menunggu pembayaran');

        $this->patch(route('admin.applications.update', $domainApplication), [
            'status' => 'Selesai',
            'admin_note' => 'Pembayaran terverifikasi.',
        ])->assertRedirect();

        $this->assertDatabaseHas('applications', [
            'id' => $domainApplication->id,
            'status' => 'Selesai',
        ]);

        // Once finalized as Selesai, the ticket cannot be edited anymore.
        $this->get(route('applications.show', $domainApplication))
            ->assertOk()
            ->assertDontSee('Simpan Perubahan')
            ->assertSee('Buka Tiket Baru');

        $this->patch(route('admin.applications.update', $domainApplication), [
            'status' => 'Menunggu pembayaran',
            'admin_note' => 'Coba ubah ulang.',
        ])->assertSessionHasErrors('status');

        $this->assertDatabaseHas('applications', [
            'id' => $domainApplication->id,
            'status' => 'Selesai',
            'admin_note' => 'Pembayaran terverifikasi.',
        ]);

        // Opening a new ticket from the locked request pre-selects village and service.
        $this->get(route('admin.applications.create', [
            'village_id' => $village->id,
            'service' => $domainApplication->service,
        ]))
            ->assertOk()
            ->assertSee('value="'.$village->id.'" data-dns-expires="" selected', false)
            ->assertSee('value="'.$domainApplication->service.'" selected', false);
    }

    public function test_rejected_request_keeps_previous_village_expiry()
    {
        $admin = $this->makeAdmin();
        $village = Village::create([
            'name' => 'Bawang',
            'district' => 'Bawang',
            'dns' => 'bawang-banjarnegara.desa.id',
            'dns_status' => 'Aktif',
            'dns_expires_at' => '2026-12-25',
            'status' => 'approved',
        ]);

        $this->actingAs($admin)->post(route('admin.applications.store'), [
            'village_id' => $village->id,
            'request_date' => '2026-12-01',
            'service' => 'Perpanjangan Domain',
            'status' => 'Menunggu pembayaran',
            'update_expiry' => '1',
            'requested_dns_expires_at' => '2027-12-25',
        ])->assertRedirect();

        $application = Application::latest()->firstOrFail();
        $this->assertSame('2026-12-25', $village->fresh()->dns_expires_at->format('Y-m-d'));

        $this->patch(route('admin.applications.update', $application), [
            'status' => 'Ditolak',
            'admin_note' => 'Dokumen belum sesuai.',
            'update_expiry' => '1',
            'requested_dns_expires_at' => '2027-12-25',
        ])->assertRedirect();

        $village->refresh();
        $application->refresh();
        $this->assertSame('2026-12-25', $village->dns_expires_at->format('Y-m-d'));
        $this->assertSame('Aktif', $village->dns_status);
        $this->assertFalse($application->update_expiry);
        $this->assertNull($application->requested_dns_expires_at);

        $this->get(route('applications.show', $application))
            ->assertOk()
            ->assertSee('25 December 2026')
            ->assertDontSee('25 December 2027')
            ->assertDontSee('Simpan Perubahan')
            ->assertSee('Buka Tiket Baru');

        // Rejected tickets are locked and cannot be edited again.
        $this->patch(route('admin.applications.update', $application), [
            'status' => 'Selesai',
            'admin_note' => 'Coba ubah setelah ditolak.',
        ])->assertSessionHasErrors('status');

        $this->assertSame('Ditolak', $application->fresh()->status);

        $this->post(route('admin.applications.store'), [
            'village_id' => $village->id,
            'request_date' => '2026-12-01',
            'service' => 'Perpanjangan Domain',
            'status' => 'Ditolak',
            'update_expiry' => '1',
            'requested_dns_expires_at' => '2028-12-25',
        ])->assertRedirect();

        $this->assertSame('2026-12-25', $village->fresh()->dns_expires_at->format('Y-m-d'));

        $this->post(route('admin.applications.store'), [
            'village_id' => $village->id,
            'request_date' => '2026-12-01',
            'service' => 'Perpanjangan Domain',
            'status' => 'Menunggu kelengkapan dokumen dari Desa',
            'update_expiry' => '1',
            'requested_dns_expires_at' => '2027-12-25',
        ])->assertRedirect();

        $approvedApp = Application::latest('id')->firstOrFail();
        $this->patch(route('admin.applications.update', $approvedApp), [
            'status' => 'Selesai',
            'update_expiry' => '1',
            'requested_dns_expires_at' => '2027-12-25',
        ])->assertRedirect();

        $this->assertSame('2027-12-25', $village->fresh()->dns_expires_at->format('Y-m-d'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('.status.waiting { color: #97610c; background: #ffedc5; }', false)
            ->assertSee('.status.approved { color: #237b4d; background: #d8f1e2; }', false)
            ->assertSee('.status.rejected { color: #b63748; background: #ffe0e5; }', false);
    }

    public function test_report_pdf_and_excel_include_all_sections_and_cumulative_recap()
    {
        $admin = $this->makeAdmin();
        $village = Village::create([
            'name' => 'Gemuruh',
            'district' => 'Bawang',
            'dns' => 'gemuruh.desa.id',
            'dns_status' => 'Aktif',
            'status' => 'approved',
        ]);

        Application::create([
            'village_id' => $village->id,
            'user_id' => $admin->id,
            'reference' => 'PL-OLD-RECAP',
            'request_date' => now()->subMonths(4)->format('Y-m-d'),
            'service' => 'Transfer domain',
            'status' => 'Selesai',
            'reason' => 'Pengajuan lama di luar periode 1 bulan.',
        ]);

        $this->actingAs($admin);

        $this->get(route('admin.reports.index', ['period' => '1m']))
            ->assertOk()
            ->assertSee('Semua PDF')
            ->assertSee('Semua Excel')
            ->assertSee('DNS Aktif')
            ->assertSee('DNS Expired')
            ->assertSee('DNS Suspend')
            ->assertSee('Segera Expired')
            ->assertSee('Pengajuan berdasarkan Jenis Layanan')
            ->assertDontSee('Rekap Jenis Layanan')
            ->assertSee('Rekapitulasi Total Keseluruhan (Awal Data s.d. Sekarang)')
            ->assertSee('Daftar Seluruh Pengajuan Layanan (Awal Data s.d. Sekarang)')
            ->assertSee('donut-seg-approved', false)
            ->assertSee('service-bar-svg', false)
            ->assertSee('Total Semua Pengajuan')
            ->assertSee('gemuruh.desa.id')
            ->assertDontSee('Rekap Pengajuan per Bulan');

        $this->get(route('admin.reports.export.all.excel', ['period' => '6m']))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.ms-excel; charset=UTF-8')
            ->assertSee('ss:Name="Rekap Layanan"', false)
            ->assertSee('ss:Name="Rekap Pengajuan"', false)
            ->assertSee('ss:Name="Jenis Layanan"', false)
            ->assertSee('ss:Name="Status DNS"', false)
            ->assertSee('ss:Name="Riwayat Desa"', false);
    }

    public function test_admin_can_upload_download_and_delete_document_templates()
    {
        Storage::fake('local');
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(route('admin.templates.store'), [
            'name' => 'Template Transfer Domain',
            'service' => 'Transfer domain',
            'document' => UploadedFile::fake()->create('template.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('admin.templates.index'));

        $this->get(route('admin.templates.index'))
            ->assertOk()
            ->assertSee('Template Transfer Domain');
        $template = \App\Models\DocumentTemplate::firstOrFail();
        Storage::disk('local')->assertExists($template->file_path);
        $this->get(route('admin.templates.download', $template))->assertOk();

        $this->delete(route('admin.templates.destroy', $template))
            ->assertRedirect(route('admin.templates.index'));
        Storage::disk('local')->assertMissing($template->file_path);
        $this->assertDatabaseMissing('document_templates', ['id' => $template->id]);
    }

    private function makeAdmin(): User
    {
        return User::create([
            'name' => 'Admin Kominfo',
            'email' => 'admin@example.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'approved',
        ]);
    }

    private function makeVillageUser(string $email = 'desa@example.test', string $villageName = 'Sukamaju'): User
    {
        $village = Village::create([
            'name' => $villageName,
            'district' => 'Banjarnegara',
            'status' => 'approved',
        ]);

        return User::create([
            'name' => 'Pengguna Desa',
            'email' => $email,
            'password' => Hash::make('password123'),
            'role' => 'village',
            'status' => 'approved',
            'village_id' => $village->id,
        ]);
    }
}
