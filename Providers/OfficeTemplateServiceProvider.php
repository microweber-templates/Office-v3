<?php

namespace Templates\Office\Providers;

use Illuminate\Support\Facades\View;
use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class OfficeTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Office';

    protected string $moduleNameLower = 'office';

    public function boot(): void
    {
        View::composer('templates.base::layouts.master', function ($view) {
            $view->with('disable_header', true);
            $view->with('disable_footer', true);
        });
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
