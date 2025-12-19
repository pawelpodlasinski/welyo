<?php
declare(strict_types=1);

namespace Test\Unit\Vehicle\Application\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

arch(description: 'Health Controller must extends AbstractController')
    ->expect(value: 'App\Controller\Health')
    ->toExtend(class: AbstractController::class);

arch(description: 'Health Controller cannot be used anywhere')
    ->expect(value: 'App\Controller\Health')
    ->toBeUsedInNothing();

arch(description: 'Home Controller must extends AbstractController')
    ->expect(value: 'App\Controller\Home')
    ->toExtend(class: AbstractController::class);

arch(description: 'Home Controller cannot be used anywhere')
    ->expect(value: 'App\Controller\Home')
    ->toBeUsedInNothing();