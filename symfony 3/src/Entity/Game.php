<?php

namespace App\Entity;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ORM\Table(name: 'games')]
#[ORM\HasLifecycleCallbacks]
class Game
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    // Поле 1: Название
    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Введите название игры')]
    #[Assert\Length(min: 2, max: 255, minMessage: 'Минимум 2 символа')]
    public string $title = '';

    // Поле 2: Описание
    #[ORM\Column(type: 'text')]
    #[Assert\NotBlank(message: 'Добавьте описание игры')]
    public string $description = '';

    // Поле 3: Год выхода
    #[ORM\Column]
    #[Assert\NotBlank(message: 'Укажите год выхода')]
    #[Assert\Range(min: 1970, max: 2030, notInRangeMessage: 'Год должен быть от {{ min }} до {{ max }}')]
    public ?int $releaseYear = null;

    // Поле 4: Оценка (от 1 до 10)
    #[ORM\Column]
    #[Assert\NotBlank(message: 'Укажите оценку')]
    #[Assert\Range(min: 1, max: 10, notInRangeMessage: 'Оценка должна быть от 1 до 10')]
    public ?float $rating = null;

    // Поле 5: Имя файла обложки
    #[ORM\Column(length: 255, nullable: true)]
    public ?string $imageName = null;

    // Поле 6 / Связь 1: Жанр
    #[ORM\ManyToOne(targetEntity: Genre::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Выберите жанр')]
    public ?Genre $genre = null;

    // Поле 7 / Связь 2: Платформа
    #[ORM\ManyToOne(targetEntity: Platform::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Выберите платформу')]
    public ?Platform $platform = null;

    // Timestamps
    #[ORM\Column]
    public ?DateTimeImmutable $createdAt = null;

    #[ORM\Column]
    public ?DateTimeImmutable $updatedAt = null;

    #[ORM\PrePersist]
    public function onPrePersist(): void
    {
        $this->createdAt = new DateTimeImmutable();
        $this->updatedAt = new DateTimeImmutable();
    }

    #[ORM\PreUpdate]
    public function onPreUpdate(): void
    {
        $this->updatedAt = new DateTimeImmutable();
    }
}
