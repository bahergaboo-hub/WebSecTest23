<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function buy(Product $product)
    {
        $user = auth()->user();

        if ($user->credit < $product->price) {
            return redirect()->back()->with('error', 'Insufficient Credit');
        }

        if ($product->quantity <= 0) {
            return redirect()->back()->with('error', 'Product is out of stock');
        }

        Purchase::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'price_paid' => $product->price,
        ]);

        $user->decrement('credit', $product->price);
        $product->decrement('quantity');

        return redirect()->back()->with('success', 'Purchase successful!');
    }

    public function myPurchases()
    {
        $purchases = auth()->user()->purchases()->with('product')->get();
        return view('purchases.index', compact('purchases'));
    }
}