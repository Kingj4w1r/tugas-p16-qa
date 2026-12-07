<?php

namespace Tests\Feature;

use App\Models\Buku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Feature Test: RESTful API Katalog Buku (Tugas P15)
 * Skenario: Positive (200/201), Validasi 422, Negative 404
 */
class BukuApiTest extends TestCase
{
    use RefreshDatabase;

    // ── 1. Positive: GET /api/buku mengembalikan 200 & struktur JSON ──────
    public function test_index_mengembalikan_daftar_buku_dengan_status_200(): void
    {
        Buku::create([
            'kode_buku'  => 'BK-001',
            'judul_buku' => 'Pemrograman Laravel',
            'penulis'    => 'Septa',
            'stok'       => 5,
        ]);

        $response = $this->getJson('/api/buku');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'status', 'pesan', 'jumlah_data', 'data',
                 ])
                 ->assertJsonFragment(['status' => true])
                 ->assertJsonFragment(['kode_buku' => 'BK-001']);
    }

    // ── 2. Positive: POST /api/buku menyimpan buku baru & status 201 ──────
    public function test_store_berhasil_menyimpan_buku_baru_dan_mengembalikan_201(): void
    {
        $payload = [
            'kode_buku'  => 'BK-002',
            'judul_buku' => 'Dasar-Dasar PHP',
            'penulis'    => 'Budi Santoso',
            'stok'       => 10,
        ];

        $response = $this->postJson('/api/buku', $payload);

        $response->assertStatus(201)
                 ->assertJsonFragment(['status' => true])
                 ->assertJsonFragment(['kode_buku' => 'BK-002']);

        $this->assertDatabaseHas('bukus', ['kode_buku' => 'BK-002']);
    }

    // ── 3. Validasi: POST dengan kode_buku kosong → 422 (bukan 500/redirect) ──
    public function test_store_mengembalikan_422_saat_kode_buku_kosong(): void
    {
        $response = $this->postJson('/api/buku', [
            'kode_buku'  => '',
            'judul_buku' => 'Judul Buku',
            'penulis'    => 'Penulis',
            'stok'       => 5,
        ]);

        $response->assertStatus(422)
                 ->assertJsonFragment(['status' => false])
                 ->assertJsonStructure(['errors']);
    }

    // ── 4. Validasi: POST dengan kode_buku duplikat → 422 ─────────────────
    public function test_store_menolak_kode_buku_duplikat_dengan_422(): void
    {
        Buku::create([
            'kode_buku'  => 'BK-DUP',
            'judul_buku' => 'Buku Pertama',
            'penulis'    => 'Penulis A',
            'stok'       => 3,
        ]);

        $response = $this->postJson('/api/buku', [
            'kode_buku'  => 'BK-DUP',
            'judul_buku' => 'Buku Kedua',
            'penulis'    => 'Penulis B',
            'stok'       => 2,
        ]);

        $response->assertStatus(422)
                 ->assertJsonFragment(['status' => false]);
    }

    // ── 5. Validasi: stok negatif → 422 ───────────────────────────────────
    public function test_store_menolak_stok_negatif_dengan_422(): void
    {
        $response = $this->postJson('/api/buku', [
            'kode_buku'  => 'BK-NEG',
            'judul_buku' => 'Buku Stok Negatif',
            'penulis'    => 'Penulis',
            'stok'       => -5,
        ]);

        $response->assertStatus(422)
                 ->assertJsonFragment(['status' => false]);
    }

    // ── 6. Positive: GET /api/buku/{id} detail buku ditemukan → 200 ───────
    public function test_show_menampilkan_detail_buku_yang_ada(): void
    {
        $buku = Buku::create([
            'kode_buku'  => 'BK-003',
            'judul_buku' => 'Laravel untuk Pemula',
            'penulis'    => 'Andi',
            'stok'       => 7,
        ]);

        $response = $this->getJson("/api/buku/{$buku->id}");

        $response->assertStatus(200)
                 ->assertJsonFragment(['kode_buku' => 'BK-003']);
    }

    // ── 7. Negative: GET /api/buku/{id} ID tidak ada → 404 ────────────────
    public function test_show_mengembalikan_404_saat_id_tidak_ditemukan(): void
    {
        $response = $this->getJson('/api/buku/99999');

        $response->assertStatus(404)
                 ->assertJsonFragment(['status' => false]);
    }

    // ── 8. Positive: PUT /api/buku/{id} update berhasil → 200 ─────────────
    public function test_update_berhasil_memperbarui_data_buku(): void
    {
        $buku = Buku::create([
            'kode_buku'  => 'BK-004',
            'judul_buku' => 'Judul Lama',
            'penulis'    => 'Penulis Lama',
            'stok'       => 2,
        ]);

        $response = $this->putJson("/api/buku/{$buku->id}", [
            'kode_buku'  => 'BK-004',
            'judul_buku' => 'Judul Baru Diperbarui',
            'penulis'    => 'Penulis Baru',
            'stok'       => 10,
        ]);

        $response->assertStatus(200)
                 ->assertJsonFragment(['status' => true]);

        $this->assertDatabaseHas('bukus', ['judul_buku' => 'Judul Baru Diperbarui']);
    }

    // ── 9. Negative: PUT ID tidak ada → 404 ───────────────────────────────
    public function test_update_mengembalikan_404_saat_id_tidak_ada(): void
    {
        $response = $this->putJson('/api/buku/99999', [
            'kode_buku'  => 'BK-XYZ',
            'judul_buku' => 'Buku Tidak Ada',
            'penulis'    => 'Penulis',
            'stok'       => 1,
        ]);

        $response->assertStatus(404);
    }

    // ── 10. Positive: DELETE /api/buku/{id} → 200 & data terhapus ─────────
    public function test_destroy_berhasil_menghapus_buku(): void
    {
        $buku = Buku::create([
            'kode_buku'  => 'BK-005',
            'judul_buku' => 'Buku Yang Dihapus',
            'penulis'    => 'Penulis',
            'stok'       => 1,
        ]);

        $response = $this->deleteJson("/api/buku/{$buku->id}");

        $response->assertStatus(200)
                 ->assertJsonFragment(['status' => true]);

        $this->assertDatabaseMissing('bukus', ['kode_buku' => 'BK-005']);
    }

    // ── 11. Negative: DELETE ID tidak ada → 404 ───────────────────────────
    public function test_destroy_mengembalikan_404_saat_id_tidak_ada(): void
    {
        $response = $this->deleteJson('/api/buku/99999');

        $response->assertStatus(404)
                 ->assertJsonFragment(['status' => false]);
    }
}
