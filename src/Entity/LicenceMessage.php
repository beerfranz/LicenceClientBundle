<?php

namespace Beerfranz\LicenceClientBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

#[ORM\Entity(repositoryClass: \Beerfranz\LicenceClientBundle\Repository\LicenceMessageRepository::class)]
class LicenceMessage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?int $refId = null;

    #[ORM\Column(type: Types::TEXT, nullable: false)]
    private ?string $message = null;

    #[ORM\Column(type: Types::STRING, length: 30, nullable: false)]
    private ?string $level = 'info';

    #[ORM\Column(type: Types::STRING, length: 30, nullable: false)]
    private ?string $type = 'userMessage'; # userQuestion, userAgreement, message

    #[ORM\Column(nullable: false)]
    private array $audiance = ['ALL'];

    public function __construct(string $refId, string $message)
    {
        $this->refId = $refId;
        $this->message = $message;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getRefId()
    {
        return $this->refId;
    }

    public function setRefId($id): self
    {
        $this->refId = $id;
        return $this;
    }

    public function getMessage(): string
    {
    	return $this->message;
    }

    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setLevel(string $level): self
    {
        $this->level = $level;
        return $this;
    }

    public function getLevel(): string
    {
    	return $this->level;
    }

    public function setAudiance(array $aud): self
    {
        $this->audiance = $aud;
        return $this;
    }

    public function getAudiance(): array
    {
        return $this->audiance;
    }
}
