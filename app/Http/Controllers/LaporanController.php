<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

/**
 * LaporanController — Tugas P17 (terhubung ke data nyata tabel bukus dari P15)
 * Fitur: Filter status, Export PDF (DomPDF), Export Excel/CSV (streamDownload + UTF-8 BOM)
 */
class LaporanController extends Controller
{
    /** Ambil data buku dari DB, filter berdasarkan stok/status */
    private function ambilDataBuku(string $status = 'Semua'): array
    {
        $query = Buku::orderBy('id', 'asc');

        $data = $query->get()->map(function ($buku) {
            $buku->status = match (true) {
                $buku->stok > 5  => 'Stok Banyak',
                $buku->stok > 0  => 'Stok Terbatas',
                default          => 'Habis',
            };
            return $buku;
        })->toArray();

        if ($status !== 'Semua') {
            $data = array_values(array_filter($data, fn ($b) => $b['status'] === $status));
        }

        return $data;
    }

    /** Hitung ringkasan statistik */
    private function hitungRingkasan(array $buku): array
    {
        return [
            'total_judul'    => count($buku),
            'total_stok'     => array_sum(array_column($buku, 'stok')),
            'stok_banyak'    => count(array_filter($buku, fn ($b) => $b['status'] === 'Stok Banyak')),
            'stok_terbatas'  => count(array_filter($buku, fn ($b) => $b['status'] === 'Stok Terbatas')),
            'habis'          => count(array_filter($buku, fn ($b) => $b['status'] === 'Habis')),
        ];
    }

    // 1. Halaman utama laporan (/laporan)
    public function index(Request $request)
    {
        $status    = $request->query('status', 'Semua');
        $buku      = $this->ambilDataBuku($status);
        $ringkasan = $this->hitungRingkasan($buku);

        return view('laporan_index', compact('buku', 'ringkasan', 'status'));
    }

    // 2. Export PDF — DomPDF stream() atau download()
    public function exportPdf(Request $request)
    {
        $status    = $request->query('status', 'Semua');
        $mode      = $request->query('mode', 'download');
        $buku      = $this->ambilDataBuku($status);
        $ringkasan = $this->hitungRingkasan($buku);

        $pdf = Pdf::loadView('laporan_pdf', [
            'buku'          => $buku,
            'status_aktif'  => $status,
            'ringkasan'     => $ringkasan,
            'tanggal_cetak' => date('d F Y'),
        ])->setPaper('a4', 'portrait');

        $namaFile = 'Laporan-Katalog-Buku-'.$status.'-'.date('Ymd').'.pdf';

        return $mode === 'stream' ? $pdf->stream($namaFile) : $pdf->download($namaFile);
    }

    // 3. Export Excel/CSV — streamDownload + UTF-8 BOM
    public function exportExcel(Request $request)
    {
        $status    = $request->query('status', 'Semua');
        $buku      = $this->ambilDataBuku($status);
        $ringkasan = $this->hitungRingkasan($buku);
        $namaFile  = 'Laporan-Katalog-Buku-'.$status.'-'.date('Ymd').'.csv';

        return response()->streamDownload(function () use ($buku, $ringkasan) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF"); // UTF-8 BOM

            fputcsv($handle, ['No', 'Kode Buku', 'Judul Buku', 'Penulis', 'Stok', 'Status'], ';');

            $no = 1;
            foreach ($buku as $row) {
                fputcsv($handle, [
                    $no++,
                    $row['kode_buku'],
                    $row['judul_buku'],
                    $row['penulis'],
                    $row['stok'],
                    $row['status'],
                ], ';');
            }

            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', 'TOTAL JUDUL', '', $ringkasan['total_judul'], ''], ';');
            fputcsv($handle, ['', '', 'TOTAL STOK', '', $ringkasan['total_stok'], ''], ';');
            fputcsv($handle, ['', '', 'STOK BANYAK', '', $ringkasan['stok_banyak'], ''], ';');
            fputcsv($handle, ['', '', 'STOK TERBATAS', '', $ringkasan['stok_terbatas'], ''], ';');
            fputcsv($handle, ['', '', 'HABIS', '', $ringkasan['habis'], ''], ';');
            fclose($handle);
        }, $namaFile, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$namaFile}\"",
        ]);
    }
}
