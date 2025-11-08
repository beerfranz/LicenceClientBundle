<?php

namespace Beerfranz\LicenceClientBundle\MessageHandler;

use Beerfranz\LicenceClientBundle\Repository\LicenceInstanceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Psr\Log\LoggerInterface;

class LicenceMessageHandlerFacade
{

    public function __construct(
        private LoggerInterface $logger,
        private MessageBusInterface $bus,
        private LicenceInstanceRepository $licenceInstanceRepo,
        private EntityManagerInterface $em,
    ) {}

    public function getLogger(): LoggerInterface
    {
        return $this->logger;
    }

    public function getBus(): MessageBusInterface
    {
        return $this->bus;
    }

    public function getLicenceInstanceRepository(): LicenceInstanceRepository
    {
        return $this->licenceInstanceRepo;
    }

    public function getEntityManager(): EntityManagerInterface
    {
        return $this->em;
    }
}
