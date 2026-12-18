<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'orders')]
class Order
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Customer::class, inversedBy: 'orders')]
    #[ORM\JoinColumn(nullable: false)]
    public Customer $customer;

    /** @var Collection<int, Book> */
    #[ORM\ManyToMany(targetEntity: Book::class)]
    #[ORM\JoinTable(name: 'order_books')]
    public Collection $books;

    /**
     * @param Book[] $books
     */
    public function __construct(Customer $customer, array $books = [])
    {
        $this->customer = $customer;
        $this->books = new ArrayCollection();

        foreach ($books as $book) {
            $this->addBook($book);
        }
    }

    public function addBook(Book $book): void
    {
        if (!$this->books->contains($book)) {
            $this->books->add($book);
        }
    }

    // 2. Сумма конкретного заказа
    public function getTotalPrice(): float
    {
        $sum = 0.0;
        foreach ($this->books as $book) {
            $sum += $book->price;
        }

        return round($sum, 2);
    }
}
