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

    // =========================================================================
    // MODULE-SPECIFIC DASHBOARDS
    // =========================================================================

    public function stock()
    {
        $stats = [
            'total_items' => \App\Models\Item::count(),
            'total_warehouses' => \App\Models\Warehouse::count(),
            'total_item_groups' => \App\Models\ItemGroup::count(),
            'low_stock_items' => \App\Models\Item::where('is_stock_item', true)
                ->where('reorder_level', '>', 0)
                ->count(),
        ];

        $recent_stock_entries = \App\Models\StockEntry::with('warehouse')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $low_stock = \App\Models\Item::where('is_stock_item', true)
            ->where('reorder_level', '>', 0)
            ->limit(10)
            ->get();

        return view('dashboards.stock', compact('stats', 'recent_stock_entries', 'low_stock'));
    }

    public function selling()
    {
        $stats = [
            'total_customers' => \App\Models\Customer::count(),
            'total_sales' => \App\Models\SalesInvoice::where('status', '!=', 'Cancelled')->sum('total_amount'),
            'total_quotations' => \App\Models\Quotation::count(),
            'total_sales_orders' => \App\Models\SalesOrder::count(),
            'pending_invoices' => \App\Models\SalesInvoice::where('status', 'Draft')->count(),
        ];

        $recent_invoices = \App\Models\SalesInvoice::with('customer')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $recent_quotations = \App\Models\Quotation::with('customer')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboards.selling', compact('stats', 'recent_invoices', 'recent_quotations'));
    }

    public function buying()
    {
        $stats = [
            'total_suppliers' => \App\Models\Supplier::count(),
            'total_purchases' => \App\Models\PurchaseInvoice::where('status', '!=', 'Cancelled')->sum('total_amount'),
            'total_purchase_orders' => \App\Models\PurchaseOrder::count(),
            'pending_invoices' => \App\Models\PurchaseInvoice::where('status', 'Draft')->count(),
        ];

        $recent_invoices = \App\Models\PurchaseInvoice::with('supplier')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $recent_orders = \App\Models\PurchaseOrder::with('supplier')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboards.buying', compact('stats', 'recent_invoices', 'recent_orders'));
    }

    public function accounts()
    {
        $stats = [
            'total_accounts' => \App\Models\Account::count(),
            'total_income' => \App\Models\Account::where('root_type', 'Income')->sum('current_balance'),
            'total_expense' => \App\Models\Account::where('root_type', 'Expense')->sum('current_balance'),
            'total_assets' => \App\Models\Account::where('root_type', 'Asset')->sum('current_balance'),
            'total_liabilities' => \App\Models\Account::where('root_type', 'Liability')->sum('current_balance'),
        ];

        $recent_journal_entries = \App\Models\JournalEntry::orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $recent_payments = \App\Models\PaymentEntry::orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboards.accounts', compact('stats', 'recent_journal_entries', 'recent_payments'));
    }

    public function hrm()
    {
        $stats = [
            'total_employees' => \App\Models\Employee::count(),
            'total_departments' => \App\Models\Department::count(),
            'active_employees' => \App\Models\Employee::where('status', 'Active')->count(),
            'pending_leaves' => \App\Models\LeaveApplication::where('status', 'Pending')->count(),
        ];

        $recent_employees = \App\Models\Employee::with('department')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $recent_leaves = \App\Models\LeaveApplication::with('employee')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboards.hrm', compact('stats', 'recent_employees', 'recent_leaves'));
    }

    public function crm()
    {
        $stats = [
            'total_leads' => \App\Models\Lead::count(),
            'total_opportunities' => \App\Models\Opportunity::count(),
            'total_campaigns' => \App\Models\Campaign::count(),
            'open_leads' => \App\Models\Lead::where('status', 'Open')->count(),
        ];

        $recent_leads = \App\Models\Lead::orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $recent_opportunities = \App\Models\Opportunity::orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboards.crm', compact('stats', 'recent_leads', 'recent_opportunities'));
    }

    public function projects()
    {
        $stats = [
            'total_projects' => \App\Models\Project::count(),
            'active_projects' => \App\Models\Project::where('status', 'Active')->count(),
            'total_tasks' => \App\Models\ProjectTask::count(),
            'completed_tasks' => \App\Models\ProjectTask::where('status', 'Completed')->count(),
        ];

        $recent_projects = \App\Models\Project::orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $recent_tasks = \App\Models\ProjectTask::with('project')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboards.projects', compact('stats', 'recent_projects', 'recent_tasks'));
    }

    public function pos()
    {
        $stats = [
            'total_invoices' => \App\Models\PosInvoice::count(),
            'today_sales' => \App\Models\PosInvoice::whereDate('posting_date', today())
                ->where('status', 'Paid')
                ->sum('grand_total'),
            'month_sales' => \App\Models\PosInvoice::whereMonth('posting_date', now()->month)
                ->where('status', 'Paid')
                ->sum('grand_total'),
        ];

        $recent_invoices = \App\Models\PosInvoice::with('customer')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboards.pos', compact('stats', 'recent_invoices'));
    }

    public function assets()
    {
        $stats = [
            'total_assets' => \App\Models\Asset::count(),
            'active_assets' => \App\Models\Asset::where('status', 'Active')->count(),
            'total_value' => \App\Models\Asset::sum('current_value'),
            'pending_maintenance' => class_exists(\App\Models\AssetMaintenance::class) 
                ? \App\Models\AssetMaintenance::where('status', 'Scheduled')->count() 
                : 0,
        ];

        $recent_assets = \App\Models\Asset::orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Try to load category relationship if it exists
        if (method_exists(\App\Models\Asset::class, 'category')) {
            $recent_assets->load('category');
        }

        $upcoming_maintenance = collect([]);
        if (class_exists(\App\Models\AssetMaintenance::class)) {
            $upcoming_maintenance = \App\Models\AssetMaintenance::where('status', 'Scheduled')
                ->where('scheduled_date', '>=', now())
                ->orderBy('scheduled_date', 'asc')
                ->limit(10)
                ->get();
            
            if (method_exists(\App\Models\AssetMaintenance::class, 'asset')) {
                $upcoming_maintenance->load('asset');
            }
        }

        return view('dashboards.assets', compact('stats', 'recent_assets', 'upcoming_maintenance'));
    }

    public function support()
    {
        $stats = [
            'total_tickets' => \App\Models\SupportTicket::count(),
            'open_tickets' => \App\Models\SupportTicket::where('status', 'Open')->count(),
            'in_progress_tickets' => \App\Models\SupportTicket::where('status', 'In Progress')->count(),
            'resolved_tickets' => \App\Models\SupportTicket::where('status', 'Resolved')->count(),
        ];

        $recent_tickets = \App\Models\SupportTicket::with('customer', 'assignedTo')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $urgent_tickets = \App\Models\SupportTicket::where('priority', 'Urgent')
            ->whereIn('status', ['Open', 'In Progress'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboards.support', compact('stats', 'recent_tickets', 'urgent_tickets'));
    }

    public function quality()
    {
        $stats = [
            'total_inspections' => \App\Models\QualityInspection::count(),
            'passed_inspections' => \App\Models\QualityInspection::where('result', 'Pass')->count(),
            'failed_inspections' => \App\Models\QualityInspection::where('result', 'Fail')->count(),
            'pending_inspections' => \App\Models\QualityInspection::where('status', 'Draft')->count(),
        ];

        $recent_inspections = \App\Models\QualityInspection::with('item')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboards.quality', compact('stats', 'recent_inspections'));
    }

    public function website()
    {
        $stats = [
            'total_products' => \App\Models\WebProduct::count(),
            'total_orders' => \App\Models\WebOrder::count(),
            'pending_orders' => \App\Models\WebOrder::where('status', 'Pending')->count(),
            'total_revenue' => \App\Models\WebOrder::where('status', 'Completed')->sum('total_amount'),
        ];

        $recent_orders = \App\Models\WebOrder::orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboards.website', compact('stats', 'recent_orders'));
    }
}
