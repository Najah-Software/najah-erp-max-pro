<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Supplier;
use App\Models\Item;
use App\Models\SalesInvoice;
use App\Models\PurchaseInvoice;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_customers' => Customer::count(),
            'total_suppliers' => Supplier::count(),
            'total_items' => Item::count(),
            'total_sales' => SalesInvoice::where('status', '!=', 'Cancelled')->sum('total_amount'),
            'total_purchases' => PurchaseInvoice::where('status', '!=', 'Cancelled')->sum('total_amount'),
            'total_accounts' => Account::count(),
        ];

        // Recent sales invoices
        $recent_sales = SalesInvoice::with('customer')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Recent purchase invoices
        $recent_purchases = PurchaseInvoice::with('supplier')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Low stock items (simplified query)
        $low_stock_items = Item::where('is_stock_item', true)
            ->where('reorder_level', '>', 0)
            ->limit(10)
            ->get()
            ->filter(function($item) {
                $currentStock = DB::table('stock_ledger')
                    ->where('item_id', $item->id)
                    ->sum('qty') ?? 0;
                $item->current_stock = $currentStock;
                return $currentStock <= $item->reorder_level;
            });

        // Chart data - last 7 days sales
        $chart_data = $this->getChartData();

        return view('dashboard', compact('stats', 'recent_sales', 'recent_purchases', 'low_stock_items', 'chart_data'));
    }

    private function getChartData()
    {
        $labels = [];
        $sales = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $labels[] = $date->format('D');
            
            $daySales = SalesInvoice::whereDate('created_at', $date->toDateString())
                ->where('status', '!=', 'Cancelled')
                ->sum('total_amount');
            
            $sales[] = (float) $daySales;
        }

        return [
            'labels' => $labels,
            'sales' => $sales,
        ];
    }
}
