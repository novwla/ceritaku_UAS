<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('user.cart', compact('cart', 'total'));
    }

    public function add(Book $book)
    {
        if ($book->stock <= 0) {
            return back()->with('error', 'Maaf, stok cerita ini sudah habis.');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$book->id])) {
            if ($cart[$book->id]['quantity'] + 1 > $book->stock) {
                return back()->with('error', 'Jumlah di keranjang sudah mencapai batas maksimal stok tersedia.');
            }
            $cart[$book->id]['quantity']++;
        } else {
            $cart[$book->id] = [
                'id'       => $book->id,
                'title'    => $book->title,
                'author'   => $book->author,
                'price'    => $book->price,
                'image'    => $book->image_url,
                'quantity' => 1,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', '"' . $book->title . '" berhasil ditambahkan ke keranjang.');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja masih kosong.');
        }

        try {
            DB::transaction(function () use ($cart) {
                $totalPrice = 0;

                // 1. Validasi ulang stok terbaru di database sebelum transaksi diproses
                foreach ($cart as $id => $item) {
                    $book = Book::lockForUpdate()->findOrFail($id);

                    if ($book->stock < $item['quantity']) {
                        throw new \Exception('Stok untuk "' . $book->title . '" tidak mencukupi (tersisa ' . $book->stock . ').');
                    }

                    $totalPrice += $book->price * $item['quantity'];
                }

                // 2. Simpan header pesanan ke tabel orders
                $order = Order::create([
                    'user_id'     => Auth::id(),
                    'total_price' => $totalPrice,
                    'status'      => 'selesai',
                ]);

                // 3. Simpan rincian item ke order_items & kurangi stok buku otomatis
                foreach ($cart as $id => $item) {
                    $book = Book::findOrFail($id);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'book_id'  => $book->id,
                        'quantity' => $item['quantity'],
                        'price'    => $book->price,
                    ]);

                    // Stok otomatis berkurang
                    $book->decrement('stock', $item['quantity']);
                }
            });

            // 4. Kosongkan keranjang setelah checkout berhasil
            session()->forget('cart');

            return redirect()->route('user.orders')
                ->with('success', 'Checkout berhasil! Pesanan tercatat dan stok buku otomatis diperbarui.');
        } catch (\Exception $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }
    }

    public function orders()
    {
        $orders = Order::with('items.book')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('user.orders', compact('orders'));
    }
}