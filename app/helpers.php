<?php

use App\Services\ModuleManager;

if (!function_exists('module_enabled')) {
    /**
     * Check if a module is enabled
     */
    function module_enabled(string $module): bool
    {
        return app(ModuleManager::class)->isEnabled($module);
    }
}

if (!function_exists('module_disabled')) {
    /**
     * Check if a module is disabled
     */
    function module_disabled(string $module): bool
    {
        return app(ModuleManager::class)->isDisabled($module);
    }
}

if (!function_exists('modules_enabled')) {
    /**
     * Check if all modules are enabled
     */
    function modules_enabled(array $modules): bool
    {
        return app(ModuleManager::class)->allEnabled($modules);
    }
}

if (!function_exists('any_module_enabled')) {
    /**
     * Check if any module is enabled
     */
    function any_module_enabled(array $modules): bool
    {
        return app(ModuleManager::class)->anyEnabled($modules);
    }
}

if (!function_exists('get_enabled_modules')) {
    /**
     * Get all enabled modules
     */
    function get_enabled_modules(): array
    {
        return app(ModuleManager::class)->getEnabledModules();
    }
}

if (!function_exists('get_edition')) {
    /**
     * Get current ERP edition
     */
    function get_edition(): string
    {
        return app(ModuleManager::class)->getEdition();
    }
}

if (!function_exists('get_edition_name')) {
    /**
     * Get current ERP edition display name
     */
    function get_edition_name(): string
    {
        return app(ModuleManager::class)->getEditionName();
    }
}

