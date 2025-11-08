<?php

namespace Beerfranz\LicenceClientBundle\MessageHandler;

use Beerfranz\LicenceClientBundle\Message\LicenceMessageInterface;

use Beerfranz\LicenceClientBundle\MessageHandler\LicenceMessageHandlerFacade;

abstract class LicenceMessageHandlerAbstract
{

	protected $licenceInstanceRepo;
	protected $em;
	protected $logger;
	protected $bus;

	public function __construct(
		LicenceMessageHandlerFacade $facade,
	) {
		$this->licenceInstanceRepo = $facade->getLicenceInstanceRepository();
		$this->em = $facade->getEntityManager();
		$this->logger = $facade->getLogger();
		$this->bus = $facade->getBus();
	}

	public function commit(LicenceMessageInterface $message, int $returnCode = 0, string $returnMessage = 'Success')
	{
		try {
			$instance = $this->licenceInstanceRepo->findSingleton();
        	$instance->commitMessage($message->getId(), $returnCode, $returnMessage);
        	$this->em->persist($instance);
        	$this->em->flush();
        } catch(\Exception $e) {
        	$this->logger->error('Failed to commit message. '. $e->getMessage());
        }
	}

}
