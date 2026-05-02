<?php

namespace Beerfranz\LicenceClientBundle\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Beerfranz\LicenceClientBundle\Entity\LicenceUserMessage;

use Symfony\Bundle\SecurityBundle\Security;

class LicenceUserMessageRepository extends ServiceEntityRepository
{
    public function __construct(
        ManagerRegistry $registry,
        private Security $security,
    )
    {
        parent::__construct($registry, LicenceUserMessage::class);
    }


    public function getUserCurrentMessages()
    {
        $user = $this->security->getUser();

        return $this->createQueryBuilder('c')
            ->andWhere('c.userId = :userId')
            ->setParameter('userId', $user->getId())
            ->andWhere('c.acknowledgedAt is NULL')
            ->orderBy('c.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function acknowledge(LicenceUserMessage $userMessage)
    {
        $user = $this->security->getUser();

        $entityManager = $this->getEntityManager();

        $message = $userMessage->getMessage();

        // If message behavior is to expect only 1 acknowledge
        if (in_array($message->getType(), ['message']))
        {
            foreach($message->getUserMessages() as $userMessage)
            {
                $userMessage->setAcknowledgedAt(new \DateTimeImmutable());
                $entityManager->persist($userMessage);
                $entityManager->flush();
            }

            return true;
        }

        $message->setAcknowledgedAt(new \DateTimeImmutable());
        $entityManager->persist($message);
        $entityManager->flush();

        return true;
    }
}
