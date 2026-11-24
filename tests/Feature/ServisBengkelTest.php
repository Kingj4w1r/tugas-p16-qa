<?php

namespace Tests\Feature;

use Tests\TestCase;

class ServisBengkelTest extends TestCase
{
    // 1. Positive Test: halaman utama berhasil diakses dan menampilkan data
    public function test_halaman_utama_bengkel_dapat_diakses(): void
    {
        $response = $this->get('/bengkel');

        $response->assertStatus(200);
        $response->assertSee('Sistem Kasir & Quality Assurance Bengkel Servis', false);
        $response->assertSee('Ahmad Fauzi');
    }

    // 2. Positive Test: perhitungan tagihan normal (SRV01 tidak ada masalah diskon)
    public function test_perhitungan_tagihan_servis_normal_akurat(): void
    {
        $response = $this->get('/bengkel/tagihan/SRV01');

        $response->assertStatus(200);
        // biaya_jasa 150000 + harga_part 250000 - diskon 50000 = 350000
        $response->assertSee('350,000');
        $response->assertSee('Ahmad Fauzi');
    }

    // 3. Exception Test: diskon melebihi subtotal → try-catch menampilkan pesan error
    public function test_error_handling_saat_diskon_melebihi_subtotal(): void
    {
        $response = $this->get('/bengkel/tagihan/SRV02');

        $response->assertStatus(200);
        $response->assertSee('melebihi subtotal tagihan');
    }

    // 4. Negative Test: kode servis tidak terdaftar → 404
    public function test_kode_servis_tidak_valid_menampilkan_error_404(): void
    {
        $response = $this->get('/bengkel/tagihan/SRV99');

        $response->assertStatus(404);
    }
}
