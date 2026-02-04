<?php

namespace App\Providers;

use App\Services\ModuleManager;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class ModulesServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Register ModuleManager as singleton for performance
        $this->app->singleton(ModuleManager::class, function ($app) {
            return new ModuleManager();
        });

        // Register facade alias
        $this->app->alias(ModuleManager::class, 'modules');
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->registerBladeDirectives();
        $this->registerViewComposers();
    }

    /**
     * Helper method to conditionally schedule tasks based on module status
     * Usage in routes/console.php:
     * 
     * if (app(ModuleManager::class)->isEnabled('hrm')) {
     *     Schedule::command('hrm:process-payroll')->daily();
     * }
     */
    public static function scheduleIfEnabled(string $module, callable $callback): void
    {
        $moduleManager = app(ModuleManager::class);
        if ($moduleManager->isEnabled($module)) {
            $callback();
        }
    }

    /**
     * Register Blade directives for module checks
     */
    protected function registerBladeDirectives(): void
    {
        // @module('stock') ... @endmodule
        Blade::directive('module', function ($expression) {
            return "<?php if(app(\App\Services\ModuleManager::class)->isEnabled({$expression})): ?>";
        });

        Blade::directive('endmodule', function () {
            return "<?php endif; ?>";
        });

        // @moduleDisabled('stock') ... @endmoduleDisabled
        Blade::directive('moduleDisabled', function ($expression) {
            return "<?php if(app(\App\Services\ModuleManager::class)->isDisabled({$expression})): ?>";
        });

        Blade::directive('endmoduleDisabled', function () {
            return "<?php endif; ?>";
        });

        // @modules(['stock', 'selling']) - all must be enabled
        Blade::directive('modules', function ($expression) {
            return "<?php if(app(\App\Services\ModuleManager::class)->allEnabled({$expression})): ?>";
        });

        Blade::directive('endmodules', function () {
            return "<?php endif; ?>";
        });

        // @anyModule(['stock', 'selling']) - any one enabled
        Blade::directive('anyModule', function ($expression) {
            return "<?php if(app(\App\Services\ModuleManager::class)->anyEnabled({$expression})): ?>";
        });

        Blade::directive('endanyModule', function () {
            return "<?php endif; ?>";
        });
    }

    /**
     * Register view composers to share module data
     */
    protected function registerViewComposers(): void
    {
        view()->composer('*', function ($view) {
            $view->with('moduleManager', app(ModuleManager::class));
        });
    }
}

