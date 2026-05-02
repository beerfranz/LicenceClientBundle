<?php

namespace Beerfranz\LicenceClientBundle\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Beerfranz\LicenceClientBundle\Entity\LicenceMessage;
use Symfony\Component\Security\Core\User\UserInterface;

class LicenceMessageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LicenceMessage::class);
    }

    public function assignMessageToUsers(LicenceMessage $message)
    {
        $userRepo = $this->entityManager->getRepository(UserInterface::class);

        $audiance = $message->getAudiance();

        if (in_array('ALL', $audiance))
        {
            // Send message to all users
            $tagetUsers = $userRepo->findAll();
        } else {
            $audianceByRoles = array_filter($message->getAudiance(), function($v) {
                return str_starts_with($v, 'ROLE_');
            });

            $tagetUsers = $userRepo->findBy(['roles' => $audianceByRoles]);
        }

        foreach($targetUsers as $user)
        {
            $userMessage = new LicenceUserMessage();
            $userMessage->setMessage($message);
            $userMessage->setUserId($userId);
            $this->entityManager->persist($userMessage);
            $this->entityManager->flush();
        }
    }
}
