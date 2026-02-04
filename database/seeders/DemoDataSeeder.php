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
        // Create Company
        $company = Company::create([
            'name' => 'Najah Trading Company',
            'legal_name' => 'Najah Trading Company Ltd.',
            'email' => 'info@najahtrading.com',
            'phone' => '+880-1234-567890',
            'address' => '123 Business Street, Dhaka',
            'city' => 'Dhaka',
            'country' => 'Bangladesh',
            'currency' => 'BDT',
            'is_active' => true,
        ]);

        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@najah.com',
            'password' => Hash::make('password'),
            'company_id' => $company->id,
            'is_active' => true,
        ]);

        // Create Warehouse
        $warehouse = Warehouse::create([
            'company_id' => $company->id,
            'name' => 'Main Warehouse',
            'code' => 'WH-001',
            'address' => '123 Warehouse Road',
            'city' => 'Dhaka',
            'country' => 'Bangladesh',
            'is_active' => true,
        ]);

        // Create Item Groups
        $electronics = ItemGroup::create([
            'company_id' => $company->id,
            'name' => 'Electronics',
            'code' => 'ELEC',
            'is_active' => true,
        ]);

        $furniture = ItemGroup::create([
            'company_id' => $company->id,
            'name' => 'Furniture',
            'code' => 'FURN',
            'is_active' => true,
        ]);

        $office = ItemGroup::create([
            'company_id' => $company->id,
            'name' => 'Office Supplies',
            'code' => 'OFF',
            'is_active' => true,
        ]);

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
            Item::create(array_merge($itemData, [
                'company_id' => $company->id,
                'is_stock_item' => true,
                'is_sales_item' => true,
                'is_purchase_item' => true,
                'is_active' => true,
            ]));
        }

        // Create Customers
        $customers = [
            ['customer_code' => 'CUST-001', 'customer_name' => 'ABC Corporation', 'email' => 'contact@abccorp.com', 'phone' => '+880-1111-222222', 'credit_limit' => 500000],
            ['customer_code' => 'CUST-002', 'customer_name' => 'XYZ Enterprises', 'email' => 'info@xyzent.com', 'phone' => '+880-2222-333333', 'credit_limit' => 300000],
            ['customer_code' => 'CUST-003', 'customer_name' => 'Tech Solutions Ltd', 'email' => 'sales@techsol.com', 'phone' => '+880-3333-444444', 'credit_limit' => 750000],
            ['customer_code' => 'CUST-004', 'customer_name' => 'Global Trading', 'email' => 'contact@globaltrade.com', 'phone' => '+880-4444-555555', 'credit_limit' => 1000000],
        ];

        foreach ($customers as $customerData) {
            Customer::create(array_merge($customerData, [
                'company_id' => $company->id,
                'customer_type' => 'Company',
                'billing_address' => '123 Customer Street',
                'city' => 'Dhaka',
                'country' => 'Bangladesh',
                'is_active' => true,
            ]));
        }

        // Create Suppliers
        $suppliers = [
            ['supplier_code' => 'SUP-001', 'supplier_name' => 'Prime Suppliers Ltd', 'email' => 'contact@primesuppliers.com', 'phone' => '+880-5555-666666'],
            ['supplier_code' => 'SUP-002', 'supplier_name' => 'Best Wholesale Co', 'email' => 'info@bestwholesale.com', 'phone' => '+880-6666-777777'],
            ['supplier_code' => 'SUP-003', 'supplier_name' => 'Quality Imports', 'email' => 'sales@qualityimports.com', 'phone' => '+880-7777-888888'],
        ];

        foreach ($suppliers as $supplierData) {
            Supplier::create(array_merge($supplierData, [
                'company_id' => $company->id,
                'supplier_type' => 'Company',
                'billing_address' => '456 Supplier Avenue',
                'city' => 'Dhaka',
                'country' => 'Bangladesh',
                'is_active' => true,
            ]));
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
            AccountType::create(array_merge($type, ['is_system' => true]));
        }

        // Create Chart of Accounts
        $assetType = AccountType::where('name', 'asset')->first();
        $incomeType = AccountType::where('name', 'income')->first();
        $expenseType = AccountType::where('name', 'expense')->first();

        Account::create([
            'company_id' => $company->id,
            'account_code' => '1000',
            'account_name' => 'Cash',
            'account_type_id' => $assetType->id,
            'root_type' => 'Asset',
            'is_active' => true,
        ]);

        Account::create([
            'company_id' => $company->id,
            'account_code' => '4000',
            'account_name' => 'Sales Revenue',
            'account_type_id' => $incomeType->id,
            'root_type' => 'Income',
            'is_active' => true,
        ]);

        Account::create([
            'company_id' => $company->id,
            'account_code' => '5000',
            'account_name' => 'Cost of Goods Sold',
            'account_type_id' => $expenseType->id,
            'root_type' => 'Expense',
            'is_active' => true,
        ]);

        $this->command->info('Demo data created successfully!');
        $this->command->info('Login with: admin@najah.com / password');
    }
}
