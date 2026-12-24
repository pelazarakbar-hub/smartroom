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

    private function roomUser(float $temperature, float $humidity): User
    {
        $user = User::create(['name' => 'Tester', 'email' => 't-'.uniqid().'@example.com', 'password' => 'password123', 'role' => 'user']);
        $room = Room::create(['name' => 'Kamar Uji']);
        $room->devices()->create(['name' => 'Kipas', 'type' => 'fan', 'is_on' => false, 'is_online' => true]);
        $room->users()->attach($user->id);
        foreach ([30, 20, 10, 2] as $minutes) {
            $room->readings()->create(['temperature' => $temperature, 'humidity' => $humidity, 'recorded_at' => now()->subMinutes($minutes)]);
        }

        return $user;
    }

    public function test_tombol_terapkan_saran_tepat_di_bawah_saran_utama(): void
    {
        $user = $this->roomUser(31, 55);

        $html = $this->actingAs($user)->get('/insight')->assertOk()->getContent();

        // Tombol harus ada (gagal bila hilang), bukan hanya benar urutannya.
        $this->assertStringContainsString('Terapkan Saran', $html);
        $this->assertStringContainsString('data-apply-insight', $html);
        $this->assertSame(1, substr_count($html, 'data-apply-insight'));

        $prioritas = strpos($html, 'Prioritas Utama');
        $judul = strpos($html, 'Gunakan kipas saat suhu tinggi', $prioritas);
        $tombol = strpos($html, 'Terapkan Saran', $judul);
        $alasan = strpos($html, 'Mengapa disarankan?', $prioritas);
        $umpanBalik = strpos($html, 'Apakah saran ini membantu?', $prioritas);

        $this->assertNotFalse($judul);
        $this->assertNotFalse($tombol);
        $this->assertNotFalse($alasan);
        // Urutan: judul saran -> Terapkan Saran -> Mengapa disarankan? -> umpan balik.
        $this->assertLessThan($alasan, $tombol);
        $this->assertLessThan($umpanBalik, $alasan);
        // Alasan hanya tampil sekali untuk saran utama.
        $this->assertSame(1, substr_count($html, 'Mengapa disarankan?'));
    }

    public function test_saran_tanpa_aksi_tidak_punya_tombol_terapkan_saran(): void
    {
        // Suhu normal, kelembapan tinggi: hanya saran "Kelembapan tinggi" yang tidak punya aksi.
        $user = $this->roomUser(25, 85);

        $html = $this->actingAs($user)->get('/insight')->assertOk()
            ->assertSee('Kelembapan tinggi')
            ->assertSee('Apakah saran ini membantu?')
            ->getContent();

        $this->assertStringNotContainsString('data-apply-insight', $html);
        $this->assertStringNotContainsString('Terapkan Saran', $html);
    }
}
