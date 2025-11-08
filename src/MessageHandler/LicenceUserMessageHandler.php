<?php

namespace Beerfranz\LicenceClientBundle\MessageHandler;

use Beerfranz\LicenceClientBundle\Entity\LicenceUserMessage as Entity;
use Beerfranz\LicenceClientBundle\Repository\LicenceUserMessageRepository;
use Beerfranz\LicenceClientBundle\Message\LicenceUserMessage;
use Beerfranz\LicenceClientBundle\MessageHandler\LicenceMessageHandlerFacade;

use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class LicenceUserMessageHandler extends LicenceMessageHandlerAbstract
{
    public function __construct(
        LicenceMessageHandlerFacade $facade,
        private LicenceUserMessageRepository $repo,
    ) {
        parent::__construct($facade);
    }
	public function __invoke(LicenceUserMessage $message)
    {
        $entity = $this->repo->findOneBy(['refId' => $message->getId()]);
        if ($entity !== null)
        {
            $this->logger->info('Message ' . $message->getId() . ' already saved');
            $this->commit($message, 0, 'Saved');
            return true;
        }
    	$entity = new Entity($message->getId(), $message->getMessage());
    	$this->em->persist($entity);
        $this->em->flush();
       	$this->commit($message, 0, 'Saved');
    }

}
