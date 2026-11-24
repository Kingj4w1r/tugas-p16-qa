<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ServisBengkelController extends Controller
{
    private $data_servis = [
        'SRV01' => [
            'pelanggan' => 'Ahmad Fauzi',
            'kendaraan' => 'Honda Vario 160',
            'biaya_jasa' => 150000,
            'harga_part' => 250000,
            'diskon' => 50000,
        ],
        'SRV02' => [
            'pelanggan' => 'Dina Marlina',
            'kendaraan' => 'Yamaha NMAX',
            'biaya_jasa' => 100000,
            'harga_part' => 80000,
            'diskon' => 250000, // Kasus ekstrem: diskon melebihi total tagihan
        ],
    ];

    public function index()
    {
        return view('bengkel_index', [
            'daftar_servis' => $this->data_servis,
        ]);
    }

    public function hitungTagihan(Request $request, $kode)
    {
        if (! isset($this->data_servis[$kode])) {
            Log::warning("Pencarian kode servis tidak valid: {$kode}");
            abort(404, "Kode servis {$kode} tidak terdaftar di database bengkel.");
        }

        $servis = $this->data_servis[$kode];

        // Fitur Debugging dd() via query parameter ?debug=1
        if ($request->query('debug') == '1') {
            dd([
                'DEBUG_MODE' => 'Inspeksi Variabel Transaksi Bengkel',
                'kode_servis' => $kode,
                'detail_data' => $servis,
            ]);
        }

        try {
            $subtotal = $servis['biaya_jasa'] + $servis['harga_part'];
            $total_bayar = $subtotal - $servis['diskon'];

            if ($total_bayar < 0) {
                throw new \Exception('Nominal diskon (Rp '.number_format($servis['diskon']).') melebihi subtotal tagihan. Total bayar tidak boleh negatif!');
            }

            Log::info("Berhasil menghitung tagihan servis {$kode}", ['total' => $total_bayar]);

            return view('bengkel_hasil', [
                'kode' => $kode,
                'servis' => $servis,
                'total_bayar' => $total_bayar,
                'pesan_error' => null,
            ]);
        } catch (\Throwable $e) {
            Log::error("Kesalahan perhitungan tagihan {$kode}: ".$e->getMessage());

            return view('bengkel_hasil', [
                'kode' => $kode,
                'servis' => $servis,
                'total_bayar' => 0,
                'pesan_error' => $e->getMessage(),
            ]);
        }
    }
}
