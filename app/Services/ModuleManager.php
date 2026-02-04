<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class ModuleManager
{
    /**
     * Cached module states for performance
     */
    protected array $moduleStates = [];

    /**
     * Module definitions from config
     */
    protected array $definitions = [];

    /**
     * Current edition
     */
    protected string $edition;

    /**
     * Whether the manager has been initialized
     */
    protected bool $initialized = false;

    /**
     * Initialize the module manager
     */
    public function __construct()
    {
        $this->boot();
    }

    /**
     * Boot the module manager and load configuration
     */
    public function boot(): void
    {
        if ($this->initialized) {
            return;
        }

        $this->edition = config('modules.edition', 'enterprise');
        $this->definitions = config('modules.definitions', []);
        $this->loadModuleStates();
        $this->initialized = true;
    }

    /**
     * Load module states based on edition or custom config
     */
    protected function loadModuleStates(): void
    {
        if ($this->edition === 'custom') {
            $this->moduleStates = config('modules.custom', []);
        } else {
            $editions = config('modules.editions', []);
            $this->moduleStates = $editions[$this->edition] ?? $editions['enterprise'] ?? [];
        }

        // Validate dependencies
        $this->validateDependencies();
    }

    /**
     * Validate and auto-enable required dependencies
     */
    protected function validateDependencies(): void
    {
        foreach ($this->moduleStates as $module => $enabled) {
            if ($enabled && isset($this->definitions[$module]['dependencies'])) {
                foreach ($this->definitions[$module]['dependencies'] as $dependency) {
                    if (!($this->moduleStates[$dependency] ?? false)) {
                        // Auto-enable dependency
                        $this->moduleStates[$dependency] = true;
                    }
                }
            }
        }
    }

    /**
     * Check if a module is enabled
     */
    public function isEnabled(string $module): bool
    {
        return (bool) ($this->moduleStates[$module] ?? false);
    }

    /**
     * Check if a module is disabled
     */
    public function isDisabled(string $module): bool
    {
        return !$this->isEnabled($module);
    }

    /**
     * Check if multiple modules are all enabled
     */
    public function allEnabled(array $modules): bool
    {
        foreach ($modules as $module) {
            if (!$this->isEnabled($module)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Check if at least one of the modules is enabled
     */
    public function anyEnabled(array $modules): bool
    {
        foreach ($modules as $module) {
            if ($this->isEnabled($module)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Get all enabled modules
     */
    public function getEnabledModules(): array
    {
        return array_keys(array_filter($this->moduleStates, fn($enabled) => $enabled));
    }

    /**
     * Get all disabled modules
     */
    public function getDisabledModules(): array
    {
        return array_keys(array_filter($this->moduleStates, fn($enabled) => !$enabled));
    }

    /**
     * Get all module states
     */
    public function getAllModules(): array
    {
        return $this->moduleStates;
    }

    /**
     * Get module definition
     */
    public function getDefinition(string $module): ?array
    {
        return $this->definitions[$module] ?? null;
    }

    /**
     * Get all module definitions
     */
    public function getAllDefinitions(): array
    {
        return $this->definitions;
    }

    /**
     * Get enabled module definitions only
     */
    public function getEnabledDefinitions(): array
    {
        return array_filter(
            $this->definitions,
            fn($def, $key) => $this->isEnabled($key),
            ARRAY_FILTER_USE_BOTH
        );
    }

    /**
     * Get current edition
     */
    public function getEdition(): string
    {
        return $this->edition;
    }

    /**
     * Get edition display name
     */
    public function getEditionName(): string
    {
        return match ($this->edition) {
            'standard' => 'Standard Edition',
            'professional' => 'Professional Edition',
            'enterprise' => 'Enterprise Edition',
            'custom' => 'Custom Configuration',
            default => ucfirst($this->edition) . ' Edition',
        };
    }

    /**
     * Check if a route prefix belongs to an enabled module
     */
    public function isRoutePrefixEnabled(string $prefix): bool
    {
        foreach ($this->definitions as $module => $definition) {
            if (isset($definition['route_prefixes']) && in_array($prefix, $definition['route_prefixes'])) {
                return $this->isEnabled($module);
            }
        }
        // If prefix not found in any module, allow it (core routes)
        return true;
    }

    /**
     * Get the module that owns a route prefix
     */
    public function getModuleByRoutePrefix(string $prefix): ?string
    {
        foreach ($this->definitions as $module => $definition) {
            if (isset($definition['route_prefixes']) && in_array($prefix, $definition['route_prefixes'])) {
                return $module;
            }
        }
        return null;
    }

    /**
     * Check if current request is for a disabled module
     */
    public function isCurrentRouteDisabled(): bool
    {
        $path = request()->path();
        $prefix = explode('/', $path)[0] ?? '';

        if (empty($prefix)) {
            return false;
        }

        $module = $this->getModuleByRoutePrefix($prefix);

        if ($module === null) {
            return false; // Core route, always enabled
        }

        return $this->isDisabled($module);
    }

    /**
     * Get module count summary
     */
    public function getModuleSummary(): array
    {
        $enabled = count($this->getEnabledModules());
        $total = count($this->moduleStates);

        return [
            'enabled' => $enabled,
            'disabled' => $total - $enabled,
            'total' => $total,
            'edition' => $this->edition,
            'edition_name' => $this->getEditionName(),
        ];
    }
}

