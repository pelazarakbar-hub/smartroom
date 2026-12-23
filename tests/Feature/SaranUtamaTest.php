<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Usability T4: tombol "Terapkan Saran" harus langsung di bawah saran utama, sebelum alasan dan umpan balik. */
class SaranUtamaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_tombol_terapkan_saran_tepat_di_bawah_saran_utama(): void
    {
        $user = User::create(['name' => 'Tester', 'email' => 't-'.uniqid().'@example.com', 'password' => 'password123', 'role' => 'user']);
        $room = Room::create(['name' => 'Kamar Uji']);
        $room->devices()->create(['name' => 'Kipas', 'type' => 'fan', 'is_on' => false, 'is_online' => true]);
        $room->users()->attach($user->id);
        foreach ([30, 20, 10, 2] as $minutes) {
            $room->readings()->create(['temperature' => 31, 'humidity' => 55, 'recorded_at' => now()->subMinutes($minutes)]);
        }

        $html = $this->actingAs($user)->get('/insight')->assertOk()->assertSee('Terapkan Saran')->getContent();

        $prioritas = strpos($html, 'Prioritas Utama');
        $tombol = strpos($html, 'data-apply-insight', $prioritas);
        $alasan = strpos($html, 'Mengapa disarankan?', $prioritas);
        $umpanBalik = strpos($html, 'Apakah saran ini membantu?', $prioritas);

        $this->assertNotFalse($tombol);
        $this->assertNotFalse($alasan);
        // Urutan: saran utama -> tombol -> alasan -> umpan balik.
        $this->assertLessThan($alasan, $tombol);
        $this->assertLessThan($umpanBalik, $alasan);
        // Alasan hanya tampil sekali untuk saran utama.
        $this->assertSame(1, substr_count($html, 'Mengapa disarankan?'));
    }
}
