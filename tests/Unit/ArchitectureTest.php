<?php
declare(strict_types=1);

namespace Tests\Unit;

arch(description: 'Check if no debugging data left in code')
    ->expect(value: 'App')
    ->not->toUse(['die', 'dd', 'dump']);

arch(description: 'Check if classes use strict types')
    ->expect(value: 'App')
    ->toUseStrictTypes()
    ->ignoring(targetsOrDependencies: 'App\Kernel');