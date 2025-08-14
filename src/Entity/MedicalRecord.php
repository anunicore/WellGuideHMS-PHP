<?php
namespace App\Entity;

use App\Repository\MedicalRecordRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MedicalRecordRepository::class)]
class MedicalRecord
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column(type:'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Patient::class)]
    private ?Patient $patient = null;

    #[ORM\Column(type:'text', nullable:true)]
    private ?string $summary = null;

    #[ORM\Column(type:'datetime', nullable:true)]
    private ?\DateTimeInterface $createdAt = null;

    public function getId(): ?int { return $this->id; }
    public function getPatient(): ?Patient { return $this->patient; }
    public function setPatient(?Patient $p): self { $this->patient = $p; return $this; }
    public function getSummary(): ?string { return $this->summary; }
    public function setSummary(?string $s): self { $this->summary = $s; return $this; }
    public function getCreatedAt(): ?\DateTimeInterface { return $this->createdAt; }
    public function setCreatedAt(?\DateTimeInterface $d): self { $this->createdAt = $d; return $this; }
}
