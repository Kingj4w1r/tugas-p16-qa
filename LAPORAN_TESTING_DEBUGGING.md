# LAPORAN TESTING & DEBUGGING — Tugas Pertemuan 16
**Proyek:** E-Perpustakaan Kampus + Bengkel QA  
**Folder:** `tugas-p16-qa`  
**Tanggal:** 24 November 2026  
**Framework:** Laravel 13 / PHP 8.5

---

## Hasil Jalankan `php artisan test` (Ringkasan)

```
Tests\Feature\ServisBengkelTest  ....  4 tests,  9 assertions  — PASS
Tests\Feature\BukuApiTest        ....  11 tests, 31 assertions  — PASS
Tests\Unit\ExampleTest           .    1 test,   1 assertion    — PASS
```
**Total: 16 tests, 41 assertions — Semua HIJAU (PASS)**

---

## Tabel Temuan Testing & Debugging

| No | Nama Fitur / URL | Skenario Uji | Jenis Error / Penyebab Masalah | Solusi Error Handling / Perbaikan Kode | Status (phpunit) |
|----|-----------------|--------------|-------------------------------|----------------------------------------|-----------------|
| 1  | `GET /bengkel` | Positive: Halaman utama bengkel dapat diakses | — (tidak ada bug) | Halaman menampilkan daftar servis `SRV01` & `SRV02` dengan benar | ✅ PASS |
| 2  | `GET /bengkel/tagihan/SRV01` | Positive: Perhitungan tagihan normal (150000+250000-50000=350000) | Logical Error Potensi: tidak ada validasi jika `biaya_jasa` atau `harga_part` bernilai negatif | Dibungkus `try-catch` + validasi `if ($total_bayar < 0) throw new \Exception(...)` | ✅ PASS |
| 3  | `GET /bengkel/tagihan/SRV02` | Exception: Diskon (Rp250.000) melebihi subtotal (Rp180.000) → total negatif | **Logical Error:** Nilai `diskon` di data SRV02 sengaja dibuat ekstrem melebihi subtotal. Tanpa try-catch, total bayar akan bernilai negatif (-Rp70.000) yang mustahil di dunia nyata | `throw new \Exception(...)` di dalam blok `try` mencegah nilai negatif. Blok `catch` menangkap & menampilkan pesan error ramah pengguna + `Log::error()` ke `storage/logs/laravel.log` | ✅ PASS |
| 4  | `GET /bengkel/tagihan/SRV99` | Negative: Kode servis tidak terdaftar → 404 | **Runtime Error:** Tanpa pengecekan `isset()`, akses key array yang tidak ada menyebabkan `Undefined array key` error (PHP Notice/Warning) | `if (!isset($this->data_servis[$kode])) abort(404, ...)` + halaman 404 kustom `errors/404.blade.php` menampilkan pesan spesifik | ✅ PASS |
| 5  | `POST /api/buku` (body kosong) | Validasi: Semua field kosong → 422 bukan 500 | **Runtime Error Potensi:** Jika pakai `$request->validate()` tanpa header `Accept: application/json`, Laravel redirect ke HTML. Bug ini diperbaiki dengan `Validator::make()` yang selalu return JSON | Menggunakan `Validator::make()` + return `response()->json(['errors' => ...], 422)` di semua endpoint API | ✅ PASS |
| 6  | `POST /api/buku` (kode duplikat) | Validasi: `kode_buku` sudah ada → 422 | **Data Integrity Error:** Tanpa rule `unique:bukus,kode_buku`, dua buku bisa memiliki kode sama sehingga query pencarian menjadi ambigu | Aturan `unique:bukus,kode_buku` di validator store + `unique:bukus,kode_buku,{$id}` di validator update (pengecualian ID saat ini) | ✅ PASS |
| 7  | `POST /api/buku` (stok negatif) | Validasi: stok = -5 → 422 | **Logical Error:** Stok buku tidak mungkin negatif. Tanpa validasi `min:0`, data tidak valid masuk ke database | Aturan `integer\|min:0` pada field `stok` di validator | ✅ PASS |
| 8  | `GET /api/buku/99999` | Negative: ID buku tidak ditemukan → 404 JSON | **Runtime Error Potensi:** Tanpa pengecekan `find()`, memanggil properti pada `null` menyebabkan `Call to member function on null` (Fatal Error) | `$buku = Buku::find($id); if (!$buku) return response()->json([...], 404);` pada setiap method yang menerima `$id` | ✅ PASS |
| 9  | `PUT /api/buku/99999` | Negative: Update ID tidak ada → 404 | Sama dengan No.8 | Sama dengan No.8 | ✅ PASS |
| 10 | `DELETE /api/buku/99999` | Negative: Delete ID tidak ada → 404 | Sama dengan No.8 | Sama dengan No.8 | ✅ PASS |
| 11 | `GET /perpus/login` | Positive: Halaman login perpustakaan tampil | — | Halaman form login ter-render dengan benar | ✅ PASS |

---

## Bug Yang Ditemukan & Diperbaiki

### Bug #1 — Logical Error: Total Tagihan Negatif (`ServisBengkelController.php`)
- **Lokasi:** `app/Http/Controllers/ServisBengkelController.php`, method `hitungTagihan()`
- **Penyebab:** Data SRV02 memiliki `diskon = 250000` sementara `subtotal = 180000`, menghasilkan `total_bayar = -70000`
- **Dampak:** Tanpa validasi, sistem menampilkan tagihan negatif kepada pelanggan — tidak logis secara bisnis
- **Perbaikan:** `if ($total_bayar < 0) throw new \Exception('Nominal diskon ... melebihi subtotal ...')`
- **Logging:** `Log::error("Kesalahan perhitungan tagihan {$kode}: ".$e->getMessage())`

### Bug #2 — Runtime Error: Akses Key Array Tidak Valid (`ServisBengkelController.php`)
- **Lokasi:** `app/Http/Controllers/ServisBengkelController.php`, method `hitungTagihan()`
- **Penyebab:** Tidak ada validasi keberadaan `$kode` di `$this->data_servis` sebelum akses
- **Dampak:** PHP melempar `Undefined array key "SRV99"` yang menampilkan halaman error 500 generik Laravel — tidak ramah pengguna
- **Perbaikan:** `if (!isset($this->data_servis[$kode])) { Log::warning(...); abort(404, "..."); }`

### Bug #3 — Potensi Logical Error: Validasi API Redirect HTML (`BukuApiController.php`)
- **Lokasi:** `app/Http/Controllers/Api/BukuApiController.php`
- **Penyebab:** Jika menggunakan `$request->validate()` tanpa header `Accept: application/json`, Laravel akan redirect ke halaman HTML bukan JSON
- **Dampak:** Client API (mobile app / frontend framework) menerima HTML bukan JSON — menyebabkan parse error
- **Perbaikan:** Semua validasi di API Controller menggunakan `Validator::make()` yang selalu return JSON 422

---

## Daftar File Yang Dibuat/Dimodifikasi

| File | Aksi | Keterangan |
|------|------|-----------|
| `app/Http/Controllers/ServisBengkelController.php` | Sudah ada | try-catch, Log::error, abort(404) sudah terimplementasi |
| `app/Http/Controllers/Api/BukuApiController.php` | Dibuat | Validator::make, JSON 422/404 responses |
| `resources/views/errors/404.blade.php` | Dibuat | Halaman error 404 kustom dengan pesan dari `$exception` |
| `tests/Feature/ServisBengkelTest.php` | Dibuat | 4 skenario: positive, exception, negative |
| `tests/Feature/BukuApiTest.php` | **Dibuat baru** | 11 skenario: GET/POST/PUT/DELETE + validasi 422 + negative 404 |
| `LAPORAN_TESTING_DEBUGGING.md` | **Dibuat baru** | Dokumen ini |
