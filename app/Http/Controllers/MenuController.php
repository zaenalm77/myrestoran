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
        $menuId = $request->input('menu_id');
        $menu = Item::find($menuId);

        if (!$menu) {
            return response()->json(
                [   'status' => 'error',
                    'message' => 'Menu item tidak ditemukan',
                ],);

        }
        
        if (isset($cart[$menuId])) {
            $cart[$menuId]['qty'] += 1;
        } else {
            $cart[$menuId] = [
                'id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->price,
                'image' => $menu->img,
                'qty' => 1,
            ];
        }
        session::put('cart', $cart);

        return response()->json(
            [   'status' => 'success',
                'message' => 'Berhasil Ditambahkan ke Keranjang',
                'cart' => $cart,
            ],);
        
    }
}
