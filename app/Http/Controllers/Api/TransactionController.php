<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        // Mengambil data transaksi diurutkan dari yang terbaru
        $transactions = Transaction::orderBy('transaction_date', 'desc')->get();
        return response()->json([
            'status' => 'success',
            'data' => $transactions
        ]);
    }

    // Fungsi store(), update(), destroy() akan ditambahkan di sini
}