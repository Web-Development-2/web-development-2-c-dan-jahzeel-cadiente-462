<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ApiAuthController extends AbstractController
{
    #[Route('/api/login', name: 'api_login', methods: ['POST'])]
    public function login(): Response
    {
        // This route is handled by the security layer
        // The Lexik JWT Authentication Bundle will automatically generate JWT token
        $user = $this->getUser();

        return new JsonResponse([
            'user' => $user->getUserIdentifier(),
            'message' => 'Login successful',
        ]);
    }
}
