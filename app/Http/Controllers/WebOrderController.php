<?php

namespace App\Http\Controllers;

use App\Models\WebOrder;
use Illuminate\Http\Request;

class WebOrderController extends Controller
{
    public function index()
    {
        $orders = WebOrder::latest()->paginate(20);
        return view('website.orders.index', compact('orders'));
    }

    public function show(WebOrder $webOrder)
    {
        $webOrder->load('items.item');
        return view('website.orders.show', compact('webOrder'));
    }

    public function updateStatus(Request $request, WebOrder $webOrder)
    {
        $validated = $request->validate([
            'order_status' => 'required|in:Pending,Processing,Shipped,Delivered,Cancelled',
        ]);

        $webOrder->update($validated);
        return redirect()->back()->with('success', 'Order status updated successfully.');
    }
}

