<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/** @psalm-suppress UnusedClass */
final class Health extends AbstractController
{
    #[Route(path: '/health-check', name: 'healthCheck', methods: ['GET'])]
    public function healthCheck(): JsonResponse
    {
        return $this->json(data: ["status" => "ok"]);
    }
}
