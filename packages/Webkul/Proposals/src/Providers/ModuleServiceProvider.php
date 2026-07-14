<?php

namespace Webkul\Proposals\Providers;

use Webkul\Core\Providers\BaseModuleServiceProvider;
use Webkul\Proposals\Models\Proposal;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        Proposal::class,
    ];
}
