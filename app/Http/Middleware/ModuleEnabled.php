<?php

namespace App\Http\Middleware;

use App\Services\ModuleManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ModuleEnabled
{
    protected ModuleManager $modules;

    public function __construct(ModuleManager $modules)
    {
        $this->modules = $modules;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$modules): Response
    {
        // If specific modules are passed, check those
        if (!empty($modules)) {
            foreach ($modules as $module) {
                if ($this->modules->isDisabled($module)) {
                    return $this->moduleDisabledResponse($module);
                }
            }
            return $next($request);
        }

        // Otherwise, check based on route prefix
        $path = $request->path();
        $prefix = explode('/', $path)[0] ?? '';

        if (!empty($prefix)) {
            $module = $this->modules->getModuleByRoutePrefix($prefix);

            if ($module !== null && $this->modules->isDisabled($module)) {
                return $this->moduleDisabledResponse($module);
            }
        }

        return $next($request);
    }

    /**
     * Return response for disabled module
     */
    protected function moduleDisabledResponse(string $module): Response
    {
        $definition = $this->modules->getDefinition($module);
        $moduleName = $definition['name'] ?? ucfirst($module);

        if (request()->expectsJson()) {
            return response()->json([
                'error' => 'Module Disabled',
                'message' => "The {$moduleName} module is not available in your current edition.",
                'module' => $module,
            ], 403);
        }

        abort(403, "The {$moduleName} module is not available in your current edition.");
    }
}

