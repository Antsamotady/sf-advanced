<?php

namespace App\DataFixtures;

use App\Entity\User;
use Fidry\AliceDataFixtures\ProcessorInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserPasswordProcessor implements ProcessorInterface
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function preProcess(string $id, object $object): void
    {
        if (!$object instanceof User) {
            return;
        }

        // Hash the password if it's set and not already hashed
        $password = $object->getPassword();
        if ($password && !str_starts_with($password, '$')) {
            $hashedPassword = $this->passwordHasher->hashPassword($object, $password);
            $object->setPassword($hashedPassword);
        }
    }

    public function postProcess(string $id, object $object): void
    {
        // Nothing to do after processing
    }
}

