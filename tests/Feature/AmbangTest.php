<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\User;
use App\Services\InsightService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Ambang suhu dan kelembapan harus sama di Beranda, AI Insight, dan aturan kipas. */
class AmbangTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function setup28(float $temperature = 28.5): array
    {
        $user = User::create(['name' => 'Tester', 'email' => 't-'.uniqid().'@example.com', 'password' => 'password123', 'role' => 'user']);
        $room = Room::create(['name' => 'Kamar Uji']);
        $room->devices()->create(['name' => 'Kipas', 'type' => 'fan', 'is_on' => false, 'is_online' => true]);
        $room->users()->attach($user->id);
        foreach ([30, 20, 10, 2] as $minutes) {
            $room->readings()->create(['temperature' => $temperature, 'humidity' => 55, 'recorded_at' => now()->subMinutes($minutes)]);
        }

        return [$user, $room];
    }

    public function test_suhu_28_5_terlalu_panas_di_semua_halaman_dan_insight(): void
    {
        [$user, $room] = $this->setup28(28.5);

        $this->actingAs($user)->get('/beranda')->assertOk()->assertSee('Terlalu panas')->assertDontSee('Perlu perhatian');
        $this->actingAs($user)->get('/ruangan')->assertOk()->assertSee('Terlalu panas');

        $fan = collect(app(InsightService::class)->analyze($room->fresh(), $user)['insights'])->firstWhere('key', 'fan');
        $this->assertSame('Gunakan kipas saat suhu tinggi', $fan['title']);
        $this->assertStringContainsString('28°C', $fan['description']);
    }

    public function test_suhu_28_masih_normal_di_beranda_dan_insight(): void
    {
        [$user, $room] = $this->setup28(28.0);

        $this->actingAs($user)->get('/beranda')->assertOk()->assertDontSee('Terlalu panas');

        $fan = collect(app(InsightService::class)->analyze($room->fresh(), $user)['insights'])->firstWhere('key', 'fan');
        $this->assertSame('ok', $fan['severity']);
    }

    public function test_terapkan_saran_kipas_memakai_ambang_dari_config(): void
    {
        [$user, $room] = $this->setup28(28.5);

        $this->actingAs($user)->postJson('/insight/fan/terapkan')->assertOk();

        $this->assertEquals(config('smartroom.suhu_kipas_nyala'), $room->fresh()->auto_fan_above);
    }

    public function test_halaman_admin_menyebut_ambang_kipas_yang_disarankan(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'a-'.uniqid().'@example.com', 'password' => 'password123', 'role' => 'admin']);
        $room = Room::create(['name' => 'Kamar Uji']);

        $this->actingAs($admin)->get('/admin/ruangan/'.$room->id.'/ubah')
            ->assertOk()->assertSee('Disarankan 28°C');
    }
}
