<?php

use App\Models\Sppd;
use App\Models\User;
use App\Models\Divisi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use function Pest\Laravel\{get, post, put, delete};

uses(RefreshDatabase::class);

// Test for creating SPPD
test('can create an sppd', function () {
    $this->withoutExceptionHandling();

    $user = User::factory()->create();
    $this->actingAs($user);

    $divisi = Divisi::factory()->create();

    $sppdData = [
        'memerintah_pegawai_nama' => 'John Doe',
        'tingkat_perjalanan_dinas' => 'Tingkat A',
        'maksud' => 'Perjalanan dinas untuk meeting',
        'kendaraan' => 'Mobil',
        'tempat_berangkat' => 'Jakarta',
        'tempat_tujuan' => 'Bandung',
        'lama_perjalanan' => 3,
        'tgl_berangkat' => '2024-01-01 08:00:00',
        'tgl_kembali' => '2024-01-04 17:00:00',
        'kegiatan_kode_rek' => 'KODE-001',
        'tgl_surat' => '2024-01-01 09:00:00',
        'ket' => 'Keterangan tambahan',
        'divisi_id' => $divisi->id,
    ];

    post('/sppd/create', $sppdData)
        ->assertStatus(201);
    $this->assertDatabaseHas('sppds', ['memerintah_pegawai_nama' => 'John Doe']);
});

// Test for reading SPPD
it('can read sppds', function () {
    $this->withoutExceptionHandling();
    $user = User::factory()->create();
    $this->actingAs($user);

    $sppd = Sppd::factory()->create();

    get('/sppd')
        ->assertStatus(200)
        ->assertSee($sppd->description);
});

// Test for updating SPPD
it('can update an sppd', function () {
    $this->withoutExceptionHandling();
    $user = User::factory()->create();
    $this->actingAs($user);

    $sppd = Sppd::factory()->create();

    $updatedData = [
        'no_sppd' => 'SPPD-5678',
        'memerintah_pegawai_nama' => 'Jane Doe',
        'tingkat_perjalanan_dinas' => 'Tingkat B',
        'maksud' => 'Perjalanan dinas untuk pelatihan',
        'kendaraan' => 'Pesawat',
        'tempat_berangkat' => 'Surabaya',
        'tempat_tujuan' => 'Yogyakarta',
        'lama_perjalanan' => 5,
        'tgl_berangkat' => '2024-02-01 08:00:00',
        'tgl_kembali' => '2024-02-06 17:00:00',
        'kegiatan_kode_rek' => 'KODE-002',
        'tgl_surat' => '2024-02-01 09:00:00',
        'ket' => 'Keterangan tambahan updated',
        'divisi_id' => $sppd->divisi_id,
    ];

    put("/sppd/{$sppd->id}", $updatedData)
        ->assertStatus(200)
        ->assertJsonFragment(['no_sppd' => 'SPPD-5678']);
});

// Test for deleting SPPD
it('can delete an sppd', function () {
    $this->withoutExceptionHandling();
    $user = User::factory()->create();
    $this->actingAs($user);

    $sppd = Sppd::factory()->create();

    delete("/sppd/{$sppd->id}")
        ->assertStatus(204);

    $this->assertDatabaseMissing('sppds', ['id' => $sppd->id]);
});
