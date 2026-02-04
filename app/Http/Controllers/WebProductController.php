<?php

namespace App\Http\Controllers;

use App\Models\WebProduct;
use App\Models\Item;
use Illuminate\Http\Request;

class WebProductController extends Controller
{
    public function index()
    {
        $products = WebProduct::with('item')->latest()->paginate(20);
        return view('website.products.index', compact('products'));
    }

    public function create()
    {
        $items = Item::where('is_sales_item', true)->where('is_active', true)->get();
        return view('website.products.create', compact('items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id|unique:web_products,item_id',
            'web_price' => 'required|numeric|min:0',
            'slug' => 'required|unique:web_products,slug',
        ]);

        WebProduct::create($validated);
        return redirect()->route('web-products.index')->with('success', 'Web product created successfully.');
    }

    public function show(WebProduct $webProduct)
    {
        $webProduct->load('item');
        return view('website.products.show', compact('webProduct'));
    }
}

