<?php

namespace App\Http\Controllers;

use App\Models\Bunga;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['qty']);

        return view('guest.cart', compact('cart', 'total'));
    }

    public function add(Request $request, $id)
    {
        $flower = Bunga::with('images')->findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                'id'    => $flower->bunga_id,
                'name'  => $flower->nama_bunga,
                'price' => $flower->harga,
                'qty'   => 1,
                'image' => $flower->images->first()?->image_path,
            ];
        }

        session()->put('cart', $cart);
        return back()->with('success', 'Berhasil menambahkan ' . $flower->nama_bunga . ' ke keranjang!');
    }

    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty'] = max(1, (int) $request->qty);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Jumlah keranjang diperbarui.');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'nama_penerima' => 'required|string|max:100',
            'no_hp'         => 'required|string|max:20',
            'alamat'        => 'required|string',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Keranjang masih kosong.');
        }

        $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['qty']);

        // Simpan pesanan ke tabel orders
        $order = Order::create([
            'user_id'       => Auth::id(),
            'nama_penerima' => $request->nama_penerima,
            'no_hp'         => $request->no_hp,
            'alamat'        => $request->alamat,
            'catatan'       => $request->catatan,
            'total_harga'   => $total,
            'status'        => 'Pending',
        ]);

        // Simpan detail item ke tabel order_items
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id'     => $order->order_id,
                'bunga_id'     => $item['id'],
                'qty'          => $item['qty'],
                'harga_satuan' => $item['price'],
            ]);
        }

        // Kosongkan keranjang setelah checkout
        session()->forget('cart');

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil dibuat! Kamu bisa memantau status pengirimanmu di sini.');
    }

    public function orders()
    {
        $orders = Order::with('items.bunga.images')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('guest.orders', compact('orders'));
    }
}