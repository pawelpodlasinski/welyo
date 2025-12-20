<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/** @psalm-suppress UnusedClass */
final class Home extends AbstractController
{
    public function __construct(
        private readonly string $helloMessage
    ) {
    }

    #[Route(path: '/hello-world', name: 'helloWorld', methods: ['GET'])]
    public function helloWorld(): JsonResponse
    {
        return $this->json(data: sprintf('Hello %s', $this->helloMessage));
    }
}
