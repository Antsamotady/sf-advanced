<?php

namespace App\DataFixtures;

use App\Entity\ApiToken;
use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Fidry\AliceDataFixtures\ProcessorInterface;

class ApiTokenProcessor implements ProcessorInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager
    ) {
    }

    public function preProcess(string $id, object $object): void
    {
        if (!$object instanceof ApiToken) {
            return;
        }

        // Generate token if it's not set or is empty
        $token = $object->getToken();
        if (empty($token)) {
            $generatedToken = bin2hex(random_bytes(60));
            $object->setToken($generatedToken);
        }

        // If owner is not set, try to resolve from database by fixture ID pattern
        if (!$object->getOwner()) {
            // Try to find user by matching fixture ID pattern (user_1, user_2, user_3)
            if (preg_match('/api_token_(\d+)/', $id, $matches)) {
                $userNumber = $matches[1];
                $userRepository = $this->entityManager->getRepository(User::class);
                
                // Map fixture numbers to emails
                $emailMap = [
                    1 => 'admin@example.com',
                    2 => 'user@example.com',
                    3 => 'editor@example.com',
                ];
                
                if (isset($emailMap[$userNumber])) {
                    $user = $userRepository->findOneBy(['email' => $emailMap[$userNumber]]);
                    if ($user) {
                        $object->setOwner($user);
                    }
                }
            }
        }
    }

    public function postProcess(string $id, object $object): void
    {
        // Nothing to do after processing
    }
}

