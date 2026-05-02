<?php

namespace Beerfranz\LicenceClientBundle\Service;

use Beerfranz\LicenceClientBundle\Repository\LicenceMessageRepository;
use Beerfranz\LicenceClientBundle\Entity\LicenceUserMessage;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;

use Symfony\Bundle\SecurityBundle\Security;

use Psr\Log\LoggerInterface;

class LicenceMessageService
{
    private $licenceUserMessageRepo = null;

    public function __construct(
        private EntityManagerInterface $em,
        private LoggerInterface $logger,
        private MessageBusInterface $bus,
        private Security $security,
    ) {
        $this->licenceUserMessageRepo = $entityManager->getRepository(LicenceUserMessage::class);
    }

    public function getUserMessages()
    {
        return $this->licenceUserMessageRepo->getUserCurrentMessages();
    }

    public function acknowledgeMessage(LicenceUserMessage $userMessage)
    {
        return $this->licenceUserMessageRepo->acknowledgeMessage($userMessage);
    }

    public function assignMessageToUsers()
    {

    }
}
