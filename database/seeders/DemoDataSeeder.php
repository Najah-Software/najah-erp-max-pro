<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use App\Models\ItemGroup;
use App\Models\Item;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Models\AccountType;
use App\Models\Account;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create Company (if doesn't exist)
        $company = Company::firstOrCreate(
            ['name' => 'Najah Trading Company'],
            [
                'legal_name' => 'Najah Trading Company Ltd.',
                'email' => 'info@najahtrading.com',
                'phone' => '+880-1234-567890',
                'address' => '123 Business Street, Dhaka',
                'city' => 'Dhaka',
                'country' => 'Bangladesh',
                'currency' => 'BDT',
                'is_active' => true,
            ]
        );

        // Create Admin User (if doesn't exist)
        $admin = User::firstOrCreate(
            ['email' => 'admin@najah.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'company_id' => $company->id,
                'is_active' => true,
            ]
        );

        // Create Warehouse (if doesn't exist)
        $warehouse = Warehouse::firstOrCreate(
            ['company_id' => $company->id, 'code' => 'WH-001'],
            [
                'name' => 'Main Warehouse',
                'address' => '123 Warehouse Road',
                'city' => 'Dhaka',
                'country' => 'Bangladesh',
                'is_active' => true,
            ]
        );

        // Create Item Groups (if don't exist)
        $electronics = ItemGroup::firstOrCreate(
            ['company_id' => $company->id, 'code' => 'ELEC'],
            ['name' => 'Electronics', 'is_active' => true]
        );

        $furniture = ItemGroup::firstOrCreate(
            ['company_id' => $company->id, 'code' => 'FURN'],
            ['name' => 'Furniture', 'is_active' => true]
        );

        $office = ItemGroup::firstOrCreate(
            ['company_id' => $company->id, 'code' => 'OFF'],
            ['name' => 'Office Supplies', 'is_active' => true]
        );

        // Create Items
        $items = [
            ['item_code' => 'LAP-001', 'name' => 'Laptop Dell XPS 15', 'item_group_id' => $electronics->id, 'standard_rate' => 85000, 'unit_of_measure' => 'PCS'],
            ['item_code' => 'MON-001', 'name' => 'Monitor LG 27"', 'item_group_id' => $electronics->id, 'standard_rate' => 25000, 'unit_of_measure' => 'PCS'],
            ['item_code' => 'KEY-001', 'name' => 'Mechanical Keyboard', 'item_group_id' => $electronics->id, 'standard_rate' => 5000, 'unit_of_measure' => 'PCS'],
            ['item_code' => 'DESK-001', 'name' => 'Office Desk', 'item_group_id' => $furniture->id, 'standard_rate' => 15000, 'unit_of_measure' => 'PCS'],
            ['item_code' => 'CHAIR-001', 'name' => 'Ergonomic Chair', 'item_group_id' => $furniture->id, 'standard_rate' => 12000, 'unit_of_measure' => 'PCS'],
            ['item_code' => 'PEN-001', 'name' => 'Ballpoint Pen Set', 'item_group_id' => $office->id, 'standard_rate' => 200, 'unit_of_measure' => 'SET'],
            ['item_code' => 'PAPER-001', 'name' => 'A4 Paper Ream', 'item_group_id' => $office->id, 'standard_rate' => 450, 'unit_of_measure' => 'REAM'],
        ];

        foreach ($items as $itemData) {
            Item::firstOrCreate(
                ['company_id' => $company->id, 'item_code' => $itemData['item_code']],
                array_merge($itemData, [
                    'is_stock_item' => true,
                    'is_sales_item' => true,
                    'is_purchase_item' => true,
                    'is_active' => true,
                ])
            );
        }

        // Create Customers
        $customers = [
            ['customer_code' => 'CUST-001', 'customer_name' => 'ABC Corporation', 'email' => 'contact@abccorp.com', 'phone' => '+880-1111-222222', 'credit_limit' => 500000],
            ['customer_code' => 'CUST-002', 'customer_name' => 'XYZ Enterprises', 'email' => 'info@xyzent.com', 'phone' => '+880-2222-333333', 'credit_limit' => 300000],
            ['customer_code' => 'CUST-003', 'customer_name' => 'Tech Solutions Ltd', 'email' => 'sales@techsol.com', 'phone' => '+880-3333-444444', 'credit_limit' => 750000],
            ['customer_code' => 'CUST-004', 'customer_name' => 'Global Trading', 'email' => 'contact@globaltrade.com', 'phone' => '+880-4444-555555', 'credit_limit' => 1000000],
        ];

        foreach ($customers as $customerData) {
            Customer::firstOrCreate(
                ['company_id' => $company->id, 'customer_code' => $customerData['customer_code']],
                array_merge($customerData, [
                    'customer_type' => 'Company',
                    'billing_address' => '123 Customer Street',
                    'city' => 'Dhaka',
                    'country' => 'Bangladesh',
                    'is_active' => true,
                ])
            );
        }

        // Create Suppliers
        $suppliers = [
            ['supplier_code' => 'SUP-001', 'supplier_name' => 'Prime Suppliers Ltd', 'email' => 'contact@primesuppliers.com', 'phone' => '+880-5555-666666'],
            ['supplier_code' => 'SUP-002', 'supplier_name' => 'Best Wholesale Co', 'email' => 'info@bestwholesale.com', 'phone' => '+880-6666-777777'],
            ['supplier_code' => 'SUP-003', 'supplier_name' => 'Quality Imports', 'email' => 'sales@qualityimports.com', 'phone' => '+880-7777-888888'],
        ];

        foreach ($suppliers as $supplierData) {
            Supplier::firstOrCreate(
                ['company_id' => $company->id, 'supplier_code' => $supplierData['supplier_code']],
                array_merge($supplierData, [
                    'supplier_type' => 'Company',
                    'billing_address' => '456 Supplier Avenue',
                    'city' => 'Dhaka',
                    'country' => 'Bangladesh',
                    'is_active' => true,
                ])
            );
        }

        // Create Account Types
        $accountTypes = [
            ['name' => 'asset', 'display_name' => 'Asset', 'root_type' => 'Asset'],
            ['name' => 'liability', 'display_name' => 'Liability', 'root_type' => 'Liability'],
            ['name' => 'equity', 'display_name' => 'Equity', 'root_type' => 'Equity'],
            ['name' => 'income', 'display_name' => 'Income', 'root_type' => 'Income'],
            ['name' => 'expense', 'display_name' => 'Expense', 'root_type' => 'Expense'],
        ];

        foreach ($accountTypes as $type) {
            AccountType::firstOrCreate(
                ['name' => $type['name']],
                array_merge($type, ['is_system' => true])
            );
        }

        // Create Chart of Accounts
        $assetType = AccountType::where('name', 'asset')->first();
        $incomeType = AccountType::where('name', 'income')->first();
        $expenseType = AccountType::where('name', 'expense')->first();

        Account::firstOrCreate(
            ['company_id' => $company->id, 'account_code' => '1000'],
            [
                'account_name' => 'Cash',
                'account_type_id' => $assetType->id,
                'root_type' => 'Asset',
                'is_active' => true,
            ]
        );

        Account::firstOrCreate(
            ['company_id' => $company->id, 'account_code' => '4000'],
            [
                'account_name' => 'Sales Revenue',
                'account_type_id' => $incomeType->id,
                'root_type' => 'Income',
                'is_active' => true,
            ]
        );

        Account::firstOrCreate(
            ['company_id' => $company->id, 'account_code' => '5000'],
            [
                'account_name' => 'Cost of Goods Sold',
                'account_type_id' => $expenseType->id,
                'root_type' => 'Expense',
                'is_active' => true,
            ]
        );

        // Create Sales Invoices
        $customers = Customer::all();
        $items = Item::all();
        
        if ($customers->count() > 0 && $items->count() > 0 && class_exists(\App\Models\SalesInvoice::class)) {
            $customer = $customers->first();
            $item1 = $items->first();
            $item2 = $items->skip(1)->first();
            
            $salesInvoice = \App\Models\SalesInvoice::firstOrCreate(
                ['invoice_no' => 'SI-2024-001'],
                [
                'company_id' => $company->id,
                'customer_id' => $customer->id,
                'invoice_no' => 'SI-2024-001',
                'invoice_date' => now()->subDays(5),
                'due_date' => now()->addDays(30),
                'status' => 'Paid',
                'subtotal' => 110000,
                'tax_amount' => 0,
                'total_amount' => 110000,
                'paid_amount' => 110000,
                'outstanding_amount' => 0,
                ]
            );
            
            if (class_exists(\App\Models\SalesInvoiceItem::class)) {
                // Only create items if they don't exist
                if (!\App\Models\SalesInvoiceItem::where('sales_invoice_id', $salesInvoice->id)->where('item_id', $item1->id)->exists()) {
                    \App\Models\SalesInvoiceItem::create([
                        'sales_invoice_id' => $salesInvoice->id,
                        'item_id'         => $item1->id,
                        'item_code'       => $item1->item_code,
                        'item_name'       => $item1->name,
                        'description'     => $item1->description,
                        'qty'             => 1,
                        'uom'             => $item1->unit_of_measure ?? 'PCS',
                        'rate'            => $item1->standard_rate,
                        'amount'          => $item1->standard_rate,
                    ]);
                }
                
                if ($item2 && !\App\Models\SalesInvoiceItem::where('sales_invoice_id', $salesInvoice->id)->where('item_id', $item2->id)->exists()) {
                    \App\Models\SalesInvoiceItem::create([
                        'sales_invoice_id' => $salesInvoice->id,
                        'item_id'         => $item2->id,
                        'item_code'       => $item2->item_code,
                        'item_name'       => $item2->name,
                        'description'     => $item2->description,
                        'qty'             => 1,
                        'uom'             => $item2->unit_of_measure ?? 'PCS',
                        'rate'            => $item2->standard_rate,
                        'amount'          => $item2->standard_rate,
                    ]);
                }
            }
        }

        // Create Purchase Invoice
        $suppliers = Supplier::all();
        if ($suppliers->count() > 0 && $items->count() > 0 && class_exists(\App\Models\PurchaseInvoice::class)) {
            $supplier = $suppliers->first();
            $item = $items->first();
            
            $purchaseInvoice = \App\Models\PurchaseInvoice::firstOrCreate(
                ['invoice_no' => 'PI-2024-001'],
                [
                'company_id' => $company->id,
                'supplier_id' => $supplier->id,
                'invoice_no' => 'PI-2024-001',
                'invoice_date' => now()->subDays(10),
                'due_date' => now()->addDays(20),
                'status' => 'Unpaid',
                'subtotal' => 85000,
                'tax_amount' => 0,
                'total_amount' => 85000,
                'paid_amount' => 0,
                'outstanding_amount' => 85000,
                ]
            );
            
            if (class_exists(\App\Models\PurchaseInvoiceItem::class)) {
                if (!\App\Models\PurchaseInvoiceItem::where('purchase_invoice_id', $purchaseInvoice->id)->where('item_id', $item->id)->exists()) {
                    \App\Models\PurchaseInvoiceItem::create([
                        'purchase_invoice_id' => $purchaseInvoice->id,
                        'item_id'            => $item->id,
                        'item_code'          => $item->item_code,
                        'item_name'          => $item->name,
                        'description'        => $item->description,
                        'qty'                => 1,
                        'uom'                => $item->unit_of_measure ?? 'PCS',
                        'rate'               => $item->standard_rate,
                        'amount'             => $item->standard_rate,
                    ]);
                }
            }
        }

        // Create HRM Data
        if (class_exists(\App\Models\Department::class)) {
            $dept = \App\Models\Department::firstOrCreate(
                ['company_id' => $company->id, 'code' => 'SALES'],
                [
                    'name' => 'Sales',
                    'is_active' => true,
                ]
            );
            
            if (class_exists(\App\Models\Employee::class)) {
                \App\Models\Employee::firstOrCreate(
                    ['company_id' => $company->id, 'employee_code' => 'EMP-001'],
                    [
                        'first_name' => 'John',
                        'last_name' => 'Doe',
                        'email' => 'john.doe@najah.com',
                        'phone' => '+880-1234-567890',
                        'joining_date' => now()->subMonths(6),
                        'department_id' => $dept->id,
                        'employment_type' => 'Full Time',
                        'base_salary' => 50000,
                        'status' => 'Active',
                    ]
                );
            }
        }

        // Create CRM Data
        if (class_exists(\App\Models\Lead::class)) {
            \App\Models\Lead::firstOrCreate(
                ['company_id' => $company->id, 'lead_code' => 'LEAD-001'],
                [
                    'lead_name' => 'New Prospect Corp',
                    'company_name' => 'New Prospect Corp',
                    'email' => 'contact@newprospect.com',
                    'phone' => '+880-9999-888888',
                    'status' => 'New',
                    'source' => 'Website',
                ]
            );
        }

        // Create Project Data
        if (class_exists(\App\Models\Project::class)) {
            $project = \App\Models\Project::firstOrCreate(
                ['company_id' => $company->id, 'project_code' => 'PROJ-001'],
                [
                    'project_name' => 'Website Redesign',
                    'status' => 'Active',
                    'start_date' => now()->subMonths(1),
                    'expected_end_date' => now()->addMonths(2),
                ]
            );
            
            if (class_exists(\App\Models\ProjectTask::class)) {
                \App\Models\ProjectTask::firstOrCreate(
                    ['company_id' => $company->id, 'project_id' => $project->id, 'task_code' => 'TASK-001'],
                    [
                        'task_name' => 'Design Mockups',
                        'status' => 'In Progress',
                        'priority' => 'High',
                    ]
                );
            }
        }

        // Create Stock Entry
        $items = Item::all();
        if (class_exists(\App\Models\StockEntry::class) && $items->count() > 0) {
            $item = $items->first();
            $stockEntry = \App\Models\StockEntry::firstOrCreate(
                ['entry_no' => 'SE-2024-001'],
                [
                    'company_id' => $company->id,
                    'stock_entry_type' => 'Material Receipt',
                    'posting_date' => now()->subDays(3),
                    'target_warehouse_id' => $warehouse->id,
                    'status' => 'Submitted',
                    'total_amount' => $item->standard_rate * 10,
                ]
            );
            
            if (class_exists(\App\Models\StockEntryItem::class)) {
                if (!\App\Models\StockEntryItem::where('stock_entry_id', $stockEntry->id)->where('item_id', $item->id)->exists()) {
                    \App\Models\StockEntryItem::create([
                        'stock_entry_id' => $stockEntry->id,
                        'item_id' => $item->id,
                        'qty' => 10,
                        'rate' => $item->standard_rate,
                        'amount' => $item->standard_rate * 10,
                    ]);
                }
            }
        }

        $this->command->info('✅ Demo data created successfully!');
        $this->command->info('');
        $this->command->info('📧 Login Credentials:');
        $this->command->info('   Email: admin@najah.com');
        $this->command->info('   Password: password');
        $this->command->info('');
        $this->command->info('📊 Demo Data Includes:');
        $this->command->info('   • Company: Najah Trading Company');
        $this->command->info('   • 3 Item Groups (Electronics, Furniture, Office Supplies)');
        $this->command->info('   • 7 Items/Products');
        $this->command->info('   • 4 Customers');
        $this->command->info('   • 3 Suppliers');
        $this->command->info('   • 1 Warehouse');
        $this->command->info('   • Chart of Accounts');
        $this->command->info('   • Sales Invoice');
        $this->command->info('   • Purchase Invoice');
        $this->command->info('   • HRM Data (Department, Employee)');
        $this->command->info('   • CRM Data (Lead)');
        $this->command->info('   • Project Data');
        $this->command->info('   • Stock Entry');
    }
}
