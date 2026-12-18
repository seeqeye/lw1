<?php

namespace App\DataFixtures;

use App\Entity\Book;
use App\Entity\Customer;
use App\Entity\Order;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // 1. Создаем книги
        $book1 = new Book('Гарри Поттер и философский камень', 850);
        $book2 = new Book('Чистый код (Роберт Мартин)', 2400);
        $book3 = new Book('Мастер и Маргарита', 650);
        $book4 = new Book('Властелин колец: Подарочное издание', 4900);
        $book5 = new Book('1984', 500);

        $manager->persist($book1);
        $manager->persist($book2);
        $manager->persist($book3);
        $manager->persist($book4);
        $manager->persist($book5);

        // 2. Создаем покупателей
        $customer1 = new Customer('Алексей Смирнов', 'alex@mail.ru');
        $customer2 = new Customer('Мария Иванова', 'maria@gmail.com');
        $customer3 = new Customer('Дмитрий Козлов', 'dima@yandex.ru');
        $customer4 = new Customer('Елена Новикова', 'elena@mail.ru');

        $manager->persist($customer1);
        $manager->persist($customer2);
        $manager->persist($customer3);
        $manager->persist($customer4);

        // 3. Создаем заказы
        $order1 = new Order($customer1, [$book1, $book3]); // 1500 руб.
        $order2 = new Order($customer1, [$book2]);         // 2400 руб. (Алексей всего: 3900, 2 заказа)
        $order3 = new Order($customer2, [$book4, $book1]); // 5750 руб. (Мария всего: 5750, 1 заказ)
        $order4 = new Order($customer3, [$book5]);         // 500 руб.  (Дмитрий всего: 500, 1 заказ)
        $order5 = new Order($customer4, [$book2, $book3]); // 3050 руб. (Елена всего: 3050, 1 заказ)

        $manager->persist($order1);
        $manager->persist($order2);
        $manager->persist($order3);
        $manager->persist($order4);
        $manager->persist($order5);

        // Сохраняем всё в MySQL
        $manager->flush();
    }
}
