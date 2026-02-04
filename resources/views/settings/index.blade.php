@extends('layouts.app-sidebar')

@section('title', 'Settings')
@section('page-title', 'Settings')
@section('breadcrumb')
    <span class="text-slate-900 dark:text-white">Settings</span>
@endsection

@section('content')
<div class="max-w-4xl">
    <div class="grid gap-6">
        <!-- Company Settings -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-slate-900 mb-4">Company Settings</h3>
            <p class="text-slate-500 mb-4">Manage your company information and preferences.</p>
            <a href="{{ route('companies.index') }}" class="btn btn-secondary">Manage Companies</a>
        </div>
        
        <!-- System Settings -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-slate-900 mb-4">System Preferences</h3>
            <form action="{{ route('settings.update') }}" method="POST">
                @csrf
                
                <div class="space-y-5">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="form-label">Default Currency</label>
                            <select name="currency" class="form-input">
                                <option value="BDT" selected>BDT - Bangladeshi Taka</option>
                                <option value="USD">USD - US Dollar</option>
                                <option value="EUR">EUR - Euro</option>
                                <option value="GBP">GBP - British Pound</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Date Format</label>
                            <select name="date_format" class="form-input">
                                <option value="d/m/Y">DD/MM/YYYY</option>
                                <option value="m/d/Y">MM/DD/YYYY</option>
                                <option value="Y-m-d">YYYY-MM-DD</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="form-label">Fiscal Year Start</label>
                            <select name="fiscal_year_start" class="form-input">
                                <option value="01">January</option>
                                <option value="04">April</option>
                                <option value="07" selected>July</option>
                                <option value="10">October</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Time Zone</label>
                            <select name="timezone" class="form-input">
                                <option value="Asia/Dhaka" selected>Asia/Dhaka (GMT+6)</option>
                                <option value="UTC">UTC</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="mt-6">
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                </div>
            </form>
        </div>
        
        <!-- Account Settings -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold text-slate-900 mb-4">My Account</h3>
            <p class="text-slate-500 mb-4">Update your profile and password.</p>
            <a href="{{ route('profile.edit') }}" class="btn btn-secondary">Edit Profile</a>
        </div>
    </div>
</div>
@endsection

