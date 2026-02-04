<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static bool isEnabled(string $module)
 * @method static bool isDisabled(string $module)
 * @method static bool allEnabled(array $modules)
 * @method static bool anyEnabled(array $modules)
 * @method static array getEnabledModules()
 * @method static array getDisabledModules()
 * @method static array getAllModules()
 * @method static array|null getDefinition(string $module)
 * @method static array getAllDefinitions()
 * @method static array getEnabledDefinitions()
 * @method static string getEdition()
 * @method static string getEditionName()
 * @method static bool isRoutePrefixEnabled(string $prefix)
 * @method static string|null getModuleByRoutePrefix(string $prefix)
 * @method static array getModuleSummary()
 *
 * @see \App\Services\ModuleManager
 */
class Modules extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return \App\Services\ModuleManager::class;
    }
}

