<?php

namespace App\Http\Controllers;

use App\Models\Buyer;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function create(Product $product)
    {
        return view('checkout', compact('product'));
    }

    public function store(Request $r, Product $product)
    {
        $data = $r->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:Restoran,Hotel,Pengepul,Pribadi',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'quantity_kg' => "required|integer|min:1|max:{$product->stock_kg}",
            'payment_method' => 'required|in:transfer,cod,ewallet',
        ]);

        $buyer = Buyer::updateOrCreate(
            ['phone' => $data['phone']],
            ['name' => $data['name'], 'type' => $data['type'], 'address' => $data['address']]
        );

        $trx = Transaction::create([
            'buyer_id' => $buyer->id,
            'product_id' => $product->id,
            'quantity_kg' => $data['quantity_kg'],
            'price_per_kg' => $product->price_per_kg,
            'total' => $product->price_per_kg * $data['quantity_kg'],
            'payment_method' => $data['payment_method'],
        ]);

        $paymentCode = match ($data['payment_method']) {
            'transfer' => '8808' . str_pad($trx->id, 8, '0', STR_PAD_LEFT),
            'ewallet'  => 'EW-' . strtoupper(Str::random(8)),
            default    => null,
        };

        $trx->update([
            'code' => 'NK-' . str_pad($trx->id, 4, '0', STR_PAD_LEFT),
            'payment_code' => $paymentCode,
        ]);

        return redirect()->route('check', ['code' => $trx->code, 'phone' => $buyer->phone])
            ->with('created', $trx->code);
    }

    public function check(Request $r)
    {
        $trx = null;
        if ($r->filled('code') && $r->filled('phone')) {
            $trx = Transaction::with('buyer', 'product.fisher.user')
                ->where('code', strtoupper($r->code))
                ->whereHas('buyer', fn($b) => $b->where('phone', $r->phone))
                ->first();
            if (!$trx) {
                session()->flash('notfound', 'Pesanan tidak ditemukan. Cek kode dan No. HP.');
            }
        }
        return view('check', compact('trx'));
    }

    public function pay(Request $r, Transaction $transaction)
    {
        abort_unless($transaction->buyer->phone === $r->phone, 403);

        if ($transaction->payment_method !== 'cod') {
            $transaction->update(['payment_status' => 'lunas']);
        }

        return redirect()->route('check', ['code' => $transaction->code, 'phone' => $r->phone])
            ->with('ok', 'Pembayaran berhasil (simulasi).');
    }
}