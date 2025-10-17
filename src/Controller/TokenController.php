<?php

namespace App\Controller;

use App\Entity\Token;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Psr\Log\LoggerInterface;

class TokenController
{
    #[Route('/api/token', name: 'api_token', methods: ['POST'])]
    public function generate(Request $request, EntityManagerInterface $em, LoggerInterface $logger): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $logger->info('Données reçues dans generate : ', $data ?? []);
        if (!isset($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return new JsonResponse(['error' => 'Invalid or missing email ' . print_r($data, true)], 400);
        }

        $email = $data['email'];
        $tokenString = bin2hex(random_bytes(32));

        $token = new Token($tokenString, $email);
        $em->persist($token);
        $em->flush();

        return new JsonResponse(['token' => $tokenString]);
    }
}
