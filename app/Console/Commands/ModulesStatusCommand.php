<?php

namespace App\Console\Commands;

use App\Services\ModuleManager;
use Illuminate\Console\Command;

class ModulesStatusCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'modules:status {module? : Check specific module status}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Display module status and enabled/disabled modules';

    /**
     * Execute the console command.
     */
    public function handle(ModuleManager $modules): int
    {
        $moduleName = $this->argument('module');

        if ($moduleName) {
            return $this->showSingleModule($modules, $moduleName);
        }

        return $this->showAllModules($modules);
    }

    /**
     * Show status for a single module
     */
    protected function showSingleModule(ModuleManager $modules, string $moduleName): int
    {
        if (!$modules->getDefinition($moduleName)) {
            $this->error("Module '{$moduleName}' not found.");
            return 1;
        }

        $enabled = $modules->isEnabled($moduleName);
        $definition = $modules->getDefinition($moduleName);

        $this->info("Module: {$definition['name']}");
        $this->line("Status: " . ($enabled ? '<fg=green>ENABLED</>' : '<fg=red>DISABLED</>'));
        $this->line("Description: {$definition['description']}");

        if (isset($definition['dependencies']) && !empty($definition['dependencies'])) {
            $this->line("Dependencies: " . implode(', ', $definition['dependencies']));
        }

        return 0;
    }

    /**
     * Show status for all modules
     */
    protected function showAllModules(ModuleManager $modules): int
    {
        $this->info("ERP Edition: {$modules->getEditionName()}");
        $this->line("Current Edition: {$modules->getEdition()}");
        $this->newLine();

        $summary = $modules->getModuleSummary();
        $this->info("Module Summary:");
        $this->line("  Enabled: <fg=green>{$summary['enabled']}</>");
        $this->line("  Disabled: <fg=red>{$summary['disabled']}</>");
        $this->line("  Total: {$summary['total']}");
        $this->newLine();

        $this->info("Module Status:");
        $this->newLine();

        $enabledModules = [];
        $disabledModules = [];

        foreach ($modules->getAllDefinitions() as $key => $definition) {
            $status = $modules->isEnabled($key);
            $statusText = $status ? '<fg=green>✓ ENABLED</>' : '<fg=red>✗ DISABLED</>';

            if ($status) {
                $enabledModules[$key] = $definition;
            } else {
                $disabledModules[$key] = $definition;
            }
        }

        if (!empty($enabledModules)) {
            $this->line("<fg=green>Enabled Modules:</>");
            foreach ($enabledModules as $key => $definition) {
                $this->line("  ✓ {$definition['name']} ({$key})");
            }
            $this->newLine();
        }

        if (!empty($disabledModules)) {
            $this->line("<fg=red>Disabled Modules:</>");
            foreach ($disabledModules as $key => $definition) {
                $this->line("  ✗ {$definition['name']} ({$key})");
            }
        }

        return 0;
    }
}

