<?php

namespace App\Controller;

use App\Entity\Token;
use App\Service\TextJustifier;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class JustifyController
{
    private $em;
    private $justifier;

    public function __construct(EntityManagerInterface $em, TextJustifier $justifier)
    {
        $this->em = $em;
        $this->justifier = $justifier;
    }

    #[Route('/api/justify', name: 'api_justify', methods: ['POST'])]
    public function justify(Request $request): JsonResponse
    {
        $authHeader = $request->headers->get('Authorization');
        if (!$authHeader || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            return new JsonResponse(['error' => 'Unauthorized'], 401);
        }

        $tokenStr = $matches[1];
        $token = $this->em->getRepository(Token::class)->find($tokenStr);
        if (!$token) {
            return new JsonResponse(['error' => 'Invalid token'], 401);
        }

        $text = trim($request->getContent());
        if (empty($text)) {
            return new JsonResponse(['error' => 'Empty text'], 400);
        }

        // count words
        $wordCount = str_word_count($text);
        $wordsToday = $token->getWordsToday();
        if ($wordsToday + $wordCount > 80000) {
            return new JsonResponse(['error' => 'Word limit exceeded'], 402);
        }

        $token->incrementWords($wordCount);
        $this->em->persist($token);
        $this->em->flush();

        $justifiedText = $this->justifier->justify($text, 80);

        return new JsonResponse(['text' => $justifiedText]);
    }
}
