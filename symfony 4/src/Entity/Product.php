<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'products')]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\Column(length: 255)]
    public string $title = '';

    #[ORM\Column(type: 'text')]
    public string $description = '';

    #[ORM\Column]
    public float $price = 0.0;

    #[ORM\Column]
    public float $weight = 0.0;

    // Один товар может находиться только на одном конкретном складе
    #[ORM\ManyToOne(targetEntity: Warehouse::class, inversedBy: 'products')]
    #[ORM\JoinColumn(nullable: false)]
    public ?Warehouse $warehouse = null;
}
