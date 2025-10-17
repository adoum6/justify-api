<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Token
{
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 64)]
    private string $token;

    #[ORM\Column(type: 'string', length: 255)]
    private string $email;

    #[ORM\Column(type: 'datetime')]
    private \DateTime $createdAt;

    #[ORM\Column(type: 'integer')]
    private int $wordsToday = 0;

    #[ORM\Column(type: 'datetime')]
    private \DateTime $lastReset;

    public function __construct(string $token, string $email)
    {
        $this->token = $token;
        $this->email = $email;
        $this->createdAt = new \DateTime();
        $this->lastReset = new \DateTime();
    }

    public function incrementWords(int $count): void
    {
        $now = new \DateTime();
        if ($now->format('Y-m-d') !== $this->lastReset->format('Y-m-d')) {
            $this->wordsToday = 0;
            $this->lastReset = $now;
        }
        $this->wordsToday += $count;
    }

    public function getWordsToday(): int
    {
        $now = new \DateTime();
        if ($now->format('Y-m-d') !== $this->lastReset->format('Y-m-d')) {
            $this->wordsToday = 0;
            $this->lastReset = $now;
        }
        return $this->wordsToday;
    }
}
