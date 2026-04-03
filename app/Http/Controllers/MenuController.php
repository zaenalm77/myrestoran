<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\Item;

class MenuController extends Controller
{
    public function index(Request $request)

    {
        $tableNumber = $request->query('meja');
        if(!$tableNumber) {
           Session::put('is_active', $tableNumber);
        }   

        $items = Item::where('is_active', 1)->orderBy('name', 'asc')->get();

        return view('customer.menu', compact('items', 'tableNumber'));
    }

    public function cart(){
        $cart = Session::get('cart');
        return view('customer.cart', compact('cart'));
    }

    public function addToCart(Request $request)
    {
        $menuId = $request->input('id');
        $menu = Item::find($menuId);

        if (!$menu) {
            return response()->json([
                'status' => 'error',
                'message' => 'Menu tidak ditemukan'
            ]);
        }

        $cart = Session::get('cart');

        if(isset($cart[$menuId])) {
            $cart[$menuId]['qty'] += 1;
        } else {
            $cart[$menuId] = [
                'id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->price,
                'image' => $menu->img,
                'qty' => 1
            ];
        }

        Session::put('cart', $cart);

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil ditambahkan ke keranjang',
            'cart' => $cart
        ]);
    }

    public function updateCart(Request $request) // Perbaikan: Request (bukan Ewquest)
{
    $menuId = $request->input('id');
    $newQty = $request->input('qty'); // Gunakan nama variabel yang konsisten

    // Ambil data keranjang dari session
    $cart = Session::get('cart');

    // Cek apakah item ada di dalam keranjang
    if (isset($cart[$menuId])) {
        
        // Jika qty adalah 0 atau kurang, hapus item dari keranjang
        if ($newQty <= 0) {
            unset($cart[$menuId]);
            Session::put('cart', $cart);
            return response()->json([
                'success' => true, 
                'message' => 'Item dihapus dari keranjang'
            ]);
        }

        // Update jumlah (quantity)
        $cart[$menuId]['qty'] = $newQty;
        
        Session::put('cart', $cart);
        Session::flash('success', 'Keranjang berhasil diperbarui');

        return response()->json([
            'success' => true,
            'message' => 'Jumlah berhasil diperbarui'
        ]);
    }

    return response()->json([
        'success' => false,
        'message' => 'Item tidak ditemukan di keranjang'
    ]);
}

    public function removeFromCart(Request $request)
    {
        $menuId = $request->input('id');
        $cart = Session::get('cart');

        if (isset($cart[$menuId])) {
            unset($cart[$menuId]);
            Session::put('cart', $cart);
            return response()->json([
                'success' => true,
                'message' => 'Item dihapus dari keranjang'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Item tidak ditemukan di keranjang'
        ]);
    }

    public function clearCart()
    {
        Session::forget('cart');
        return redirect()->route('cart')->with('success', 'Keranjang berhasil dikosongkan');
    }
}
