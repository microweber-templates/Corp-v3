<?php

namespace Templates\Corp\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class CorpTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Corp';

    protected string $moduleNameLower = 'corp';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
