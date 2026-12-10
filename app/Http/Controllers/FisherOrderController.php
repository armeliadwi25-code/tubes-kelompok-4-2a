<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class FisherOrderController extends Controller
{
    private function fisher()
    {
        return Auth::user()->fisher;
    }

    public function advance(Transaction $transaction)
    {
        $product = $transaction->product;
        abort_unless($product->fisher_id === $this->fisher()->id, 403);

        $next = ['pending' => 'dikonfirmasi', 'dikonfirmasi' => 'dikirim', 'dikirim' => 'selesai'];
        if (!isset($next[$transaction->status])) return back();

        if ($transaction->status === 'pending') {
            if ($product->stock_kg < $transaction->quantity_kg) {
                return back()->withErrors(['stok' => 'Stok tidak cukup untuk konfirmasi.']);
            }
            $product->decrement('stock_kg', $transaction->quantity_kg);
        }

        $update = ['status' => $next[$transaction->status]];
        if ($update['status'] === 'selesai' && $transaction->payment_method === 'cod') {
            $update['payment_status'] = 'lunas';
        }
        $transaction->update($update);

        return back()->with('ok', 'Status diperbarui.');
    }
}