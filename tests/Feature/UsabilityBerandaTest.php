<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Perbaikan dari usability test: pintasan riwayat, status kipas bertulisan, dan tombol saran utama. */
class UsabilityBerandaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function userWithFan(bool $fanOn): User
    {
        $user = User::create(['name' => 'Tester', 'email' => 'u-'.uniqid().'@example.com', 'password' => 'password123', 'role' => 'user']);
        $room = Room::create(['name' => 'Kamar Uji']);
        $room->users()->attach($user->id);
        $room->devices()->create(['name' => 'Kipas', 'type' => 'fan', 'is_on' => $fanOn, 'is_online' => true]);
        $room->readings()->create(['temperature' => 30, 'humidity' => 55, 'recorded_at' => now()->subMinute()]);

        return $user;
    }

    public function test_beranda_punya_pintasan_riwayat_aktivitas(): void
    {
        $this->actingAs($this->userWithFan(false))->get('/beranda')->assertOk()
            ->assertSee('href="'.route('app.activity').'"', false)
            ->assertSee('Riwayat aktivitas')
            ->assertSee('Lihat kapan kipas dan perangkat lain terakhir dinyalakan');
    }

    public function test_beranda_menyebut_status_kipas_dengan_teks(): void
    {
        $this->actingAs($this->userWithFan(false))->get('/beranda')->assertOk()
            ->assertSee('Kipas saat ini:')->assertSee('Mati')->assertSee('Nyalakan kipas');

        $this->actingAs($this->userWithFan(true))->get('/beranda')->assertOk()
            ->assertSee('Kipas saat ini:')->assertSee('Nyala')->assertSee('Matikan kipas');
    }

    public function test_akses_riwayat_lewat_profil_tetap_ada(): void
    {
        $this->actingAs($this->userWithFan(false))->get('/profil')->assertOk()
            ->assertSee('href="'.route('app.activity').'"', false);
    }
}
