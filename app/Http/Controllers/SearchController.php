<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\SalesInvoice;
use App\Models\PurchaseInvoice;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }
        
        $results = [];
        
        // Search Items
        if (module_enabled('stock')) {
            $items = Item::where('item_name', 'like', "%{$query}%")
                ->orWhere('item_code', 'like', "%{$query}%")
                ->limit(5)
                ->get();
            
            foreach ($items as $item) {
                $results[] = [
                    'id' => $item->id,
                    'type' => 'item',
                    'title' => $item->item_name,
                    'subtitle' => $item->item_code,
                    'url' => route('items.show', $item->id),
                    'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
                ];
            }
        }
        
        // Search Customers
        if (module_enabled('selling')) {
            $customers = Customer::where('customer_name', 'like', "%{$query}%")
                ->orWhere('customer_code', 'like', "%{$query}%")
                ->limit(5)
                ->get();
            
            foreach ($customers as $customer) {
                $results[] = [
                    'id' => $customer->id,
                    'type' => 'customer',
                    'title' => $customer->customer_name,
                    'subtitle' => $customer->customer_code,
                    'url' => route('customers.show', $customer->id),
                    'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
                ];
            }
        }
        
        // Search Sales Invoices
        if (module_enabled('selling')) {
            $invoices = SalesInvoice::where('invoice_no', 'like', "%{$query}%")
                ->limit(5)
                ->get();
            
            foreach ($invoices as $invoice) {
                $results[] = [
                    'id' => $invoice->id,
                    'type' => 'invoice',
                    'title' => $invoice->invoice_no,
                    'subtitle' => 'Sales Invoice - ৳' . number_format($invoice->total_amount, 0),
                    'url' => route('sales-invoices.show', $invoice->id),
                    'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                ];
            }
        }
        
        return response()->json($results);
    }
}
