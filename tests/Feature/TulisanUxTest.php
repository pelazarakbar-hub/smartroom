<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Teks antarmuka dan perilaku kecil hasil perbaikan UX writing tahap 13-22. */
class TulisanUxTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function user(string $role = 'user'): User
    {
        return User::create(['name' => 'Tester '.$role, 'email' => $role.'-'.uniqid().'@example.com', 'password' => 'password123', 'role' => $role]);
    }

    public function test_saklar_perangkat_offline_diberi_data_offline_dan_simulasi_tidak(): void
    {
        $user = $this->user();
        $room = Room::create(['name' => 'Kamar Uji']);
        $room->users()->attach($user->id);
        $room->devices()->create(['name' => 'Lampu Mati', 'type' => 'lamp', 'is_on' => false, 'is_online' => false]);
        $room->devices()->create(['name' => 'Kipas Simulasi', 'type' => 'fan', 'is_on' => false, 'is_online' => true]);

        $html = $this->actingAs($user)->get('/perangkat')->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, 'data-offline'));

        // Tidak ada saklar yang memakai atribut disabled (offline dibedakan lewat data-offline).
        preg_match_all('/<button[^>]*data-device-toggle[^>]*>/s', $html, $toggles);
        $this->assertCount(2, $toggles[0]);
        foreach ($toggles[0] as $tag) {
            $this->assertDoesNotMatchRegularExpression('/\sdisabled\b/', $tag);
        }
    }

    public function test_pesan_peran_memakai_admin_dan_pengguna(): void
    {
        $admin = $this->user('admin');
        $target = $this->user();

        $this->actingAs($admin)->patch("/admin/pengguna/{$target->id}/peran", ['role' => 'admin'])
            ->assertSessionHas('status', "Peran {$target->name} berhasil diubah menjadi Admin.");
        $this->actingAs($admin)->patch("/admin/pengguna/{$target->id}/peran", ['role' => 'user'])
            ->assertSessionHas('status', "Peran {$target->name} berhasil diubah menjadi Pengguna.");
    }

    public function test_pesan_hapus_dan_simpan_profil_memakai_pola_berhasil(): void
    {
        $admin = $this->user('admin');
        $target = $this->user();
        $this->actingAs($admin)->delete("/admin/pengguna/{$target->id}")
            ->assertSessionHas('status', "Akun {$target->name} berhasil dihapus.");

        $user = $this->user();
        $this->actingAs($user)->post('/profil/nama', ['name' => 'Nama Baru'])
            ->assertSessionHas('status', 'Profil berhasil disimpan.');
    }

    public function test_dashboard_admin_menghitung_aktif_hanya_untuk_perangkat_online(): void
    {
        $admin = $this->user('admin');
        $room = Room::create(['name' => 'Kamar Uji']);
        $room->devices()->create(['name' => 'Lampu A', 'type' => 'lamp', 'is_on' => true, 'is_online' => true]);
        $room->devices()->create(['name' => 'Lampu B', 'type' => 'lamp', 'is_on' => true, 'is_online' => false]);

        $response = $this->actingAs($admin)->get('/admin')->assertOk();
        $response->assertSee('melapor dalam 2 menit terakhir');
        $response->assertViewHas('stats', fn ($stats) => $stats['online'] === 1 && $stats['active'] === 1);
    }

    public function test_beranda_menyebut_waktu_data_bukan_status_online(): void
    {
        $user = $this->user();
        $room = Room::create(['name' => 'Kamar Uji']);
        $room->users()->attach($user->id);
        $room->readings()->create(['temperature' => 26, 'recorded_at' => now()->subMinutes(3)]);

        $this->actingAs($user)->get('/beranda')->assertOk()
            ->assertSee('Data terakhir diterima 3 menit lalu')
            ->assertDontSee('Semua sensor aktif');
    }

    public function test_teks_register_halaman_tanpa_ruangan_dan_landing(): void
    {
        $this->get('/register')->assertOk()->assertSee('Buat akun SmartRoom untuk mulai memantau ruangan.');

        $this->actingAs($this->user())->get('/beranda')->assertOk()->assertSee('Hubungi admin');

        auth()->logout();
        $this->get('/')->assertOk()
            ->assertSee('data-suhu-max="28"', false)
            ->assertSee('Buka menu')
            ->assertDontSee('<span>Terang</span>', false);
    }

    public function test_teks_ambang_memakai_atau_lebih_dan_normal(): void
    {
        $user = $this->user();
        $room = Room::create(['name' => 'Kamar Uji']);
        $room->devices()->create(['name' => 'Kipas', 'type' => 'fan', 'is_on' => false, 'is_online' => true]);
        $room->users()->attach($user->id);
        $room->readings()->create(['temperature' => 25, 'humidity' => 55, 'recorded_at' => now()->subMinutes(1)]);

        $this->actingAs($user)->get('/ruangan')->assertOk()->assertSee('Normal: 22–28°C');
        $this->actingAs($user)->postJson('/insight/fan/terapkan')->assertOk()
            ->assertJsonFragment(['message' => 'Kipas akan menyala saat suhu 28°C atau lebih.']);
    }
}
