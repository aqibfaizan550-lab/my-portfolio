<?php

namespace App\Http\Controllers;
use App\Models\cart;
use App\Models\Header;
use App\Models\slider;
use App\Models\headerinfo;
use App\Models\footerinfo;
use App\Models\copyright;
use App\Models\footerlinks;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(){
        $sliders = slider::all();
        $header = Header::first();
        $footer_info = footerinfo::first();
        $usefull_links = footerlinks::where('position', 'usefull_links')->get();
        $my_accounts = footerlinks::where('position', 'my_account')->get();
        $customer_services = footerlinks::where('position', 'customer_service')->get();
        $copyright = Copyright::first();
        $cartItems = Cart::with(['product'])->get();


        return view('cart', get_defined_vars());
    }

    public function delete($id){
        $cart = Cart::findOrFail($id);
        $cart->delete();
        return redirect()->route('product.cart');
    }
}
