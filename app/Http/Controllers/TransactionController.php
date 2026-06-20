<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    private function seedIfEmpty()
    {
        if (Transaction::count() === 0) {
            $dummyData = [
                ['tanggal' => '2026-05-01', 'kategori' => 'Iuran Anggota', 'keterangan' => 'Iuran bulanan angkatan 2024', 'jenis' => 'masuk', 'nominal' => 3500000],
                ['tanggal' => '2026-05-03', 'kategori' => 'Konsumsi', 'keterangan' => 'Pembelian konsumsi untuk Makrab SI 2026', 'jenis' => 'keluar', 'nominal' => 1200000],
                ['tanggal' => '2026-05-07', 'kategori' => 'Dana Fakultas', 'keterangan' => 'Alokasi dana operasional semester genap', 'jenis' => 'masuk', 'nominal' => 5000000],
                ['tanggal' => '2026-05-10', 'kategori' => 'Perlengkapan', 'keterangan' => 'Pembelian atribut HMSI (jaket, pin)', 'jenis' => 'keluar', 'nominal' => 2750000],
                ['tanggal' => '2026-05-14', 'kategori' => 'Sponsor', 'keterangan' => 'Sponsor dari PT Solusi Digital Nusantara', 'jenis' => 'masuk', 'nominal' => 2000000],
                ['tanggal' => '2026-05-17', 'kategori' => 'Transportasi', 'keterangan' => 'Biaya transportasi kunjungan industri', 'jenis' => 'keluar', 'nominal' => 850000],
                ['tanggal' => '2026-05-20', 'kategori' => 'Iuran Anggota', 'keterangan' => 'Iuran bulanan angkatan 2025', 'jenis' => 'masuk', 'nominal' => 2800000],
            ];
            foreach ($dummyData as $data) {
                Transaction::create($data);
            }
        }
    }

    public function dashboard()
    {
        $this->seedIfEmpty();
        
        $totalPemasukan = Transaction::where('jenis', 'masuk')->sum('nominal');
        $totalPengeluaran = Transaction::where('jenis', 'keluar')->sum('nominal');
        $totalSaldo = $totalPemasukan - $totalPengeluaran;

        // Ambil akumulasi nominal bulanan dari database secara dinamis
        $monthlyData = Transaction::selectRaw("
            MONTH(tanggal) as bulan,
            SUM(CASE WHEN jenis = 'masuk' THEN nominal ELSE 0 END) as total_masuk,
            SUM(CASE WHEN jenis = 'keluar' THEN nominal ELSE 0 END) as total_keluar
        ")
        ->whereYear('tanggal', 2026) // Sesuai periode kepengurusan 2026
        ->groupBy('bulan')
        ->get()
        ->keyBy('bulan');

        // Susun struktur data untuk Chart.js (Januari - Desember)
        $namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $pemasukanBulanan = [];
        $pengeluaranBulanan = [];

        for ($i = 1; $i <= 12; $i++) {
            $pemasukanBulanan[] = $monthlyData->has($i) ? (float)$monthlyData[$i]->total_masuk : 0;
            $pengeluaranBulanan[] = $monthlyData->has($i) ? (float)$monthlyData[$i]->total_keluar : 0;
        }

        return view('dashboard', compact(
            'totalSaldo', 
            'totalPemasukan', 
            'totalPengeluaran', 
            'namaBulan', 
            'pemasukanBulanan', 
            'pengeluaranBulanan'
        ));
    }

    public function index()
    {
        $this->seedIfEmpty();
        $transactions = Transaction::orderBy('tanggal', 'asc')->get();
        
        $runningBalance = 0;
        foreach ($transactions as $trx) {
            if ($trx->jenis == 'masuk') {
                $runningBalance += $trx->nominal;
            } else {
                $runningBalance -= $trx->nominal;
            }
            $trx->sisa_kas = $runningBalance;
        }

        return view('jurnal', compact('transactions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'kategori' => 'required|string|max:255',
            'keterangan' => 'required|string',
            'jenis' => 'required|in:masuk,keluar',
            'nominal' => 'required|numeric|min:1',
        ]);

        Transaction::create($request->all());
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil ditambahkan!');
    }

    public function exportCsv()
    {
        $fileName = 'jurnal_buku_kas_' . date('Y-m-d') . '.csv';
        $transactions = Transaction::orderBy('tanggal', 'asc')->get();

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['NO', 'TANGGAL', 'KATEGORI', 'KETERANGAN', 'STATUS', 'NOMINAL'];

        $callback = function() use($transactions, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($transactions as $index => $trx) {
                fputcsv($file, [
                    $index + 1,
                    $trx->tanggal,
                    $trx->kategori,
                    $trx->keterangan,
                    $trx->jenis == 'masuk' ? 'Masuk' : 'Keluar',
                    (float)$trx->nominal,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ==========================================
    // METHOD BARU: EDIT, UPDATE, & DESTROY
    // ==========================================

    /**
     * Menampilkan halaman/form edit transaksi berdasarkan ID
     */
    public function edit($id)
    {
        $transaction = Transaction::findOrFail($id);
        
        // Membuka file view form edit (misal: resources/views/transaction-edit.blade.php)
        return view('transaction-edit', compact('transaction'));
    }

    /**
     * Memproses pembaruan data transaksi ke database
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'kategori' => 'required|string|max:255',
            'keterangan' => 'required|string',
            'jenis' => 'required|in:masuk,keluar',
            'nominal' => 'required|numeric|min:1',
        ]);

        $transaction = Transaction::findOrFail($id);
        $transaction->update($request->all());

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui!');
    }

    /**
     * Menghapus data transaksi dari database
     */
    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->delete();

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus!');
    }
}