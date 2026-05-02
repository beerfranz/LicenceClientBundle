<?php

namespace Beerfranz\LicenceClientBundle\Entity;

use Beerfranz\LicenceClientBundle\Entity\LicenceMessage;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

#[ORM\Entity(repositoryClass: \Beerfranz\LicenceClientBundle\Repository\LicenceUserMessageRepository::class)]
class LicenceUserMessage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(nullable: false)]
    private LicenceMessage $message;

    #[ORM\Column(nullable: false)]
    private ?int $userId = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $acknowledgedAt = null;

    #[ORM\Column(nullable: true)]
    private ?string $response = null;

    public function getId(): string
    {
        return $this->id;
    }

    public function getMessage(): LicenceMessage
    {
        return $this->message;
    }

    public function setMessage(LicenceMessage $message): self
    {
        $this->message = $message;
        return $this;
    }

    public function getUserId(): ?int
    {
    	return $this->userId;
    }

    public function setUserId(int $userId): self
    {
        $this->userId = $userId;
        return $this;
    }

    public function getAcknowledgedAt(): ?\DateTimeImmutable
    {
    	return $this->level;
    }
}
