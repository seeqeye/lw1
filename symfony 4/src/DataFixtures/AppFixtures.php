<?php

namespace App\DataFixtures;

use App\Entity\Product;
use App\Entity\Warehouse;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Создаю два тестовых склада
        $warehouse1 = new Warehouse();
        $warehouse1->name = 'Центральный склад';
        $warehouse1->address = 'г. Москва, ул. Ленина, д. 10';

        $warehouse2 = new Warehouse();
        $warehouse2->name = 'Северный терминал';
        $warehouse2->address = 'г. Москва, Дмитровское шоссе, д. 85';

        $manager->persist($warehouse1);
        $manager->persist($warehouse2);

        // Создаю товары и привязываю каждый к конкретному складу
        $product1 = new Product();
        $product1->title = 'Ноутбук ASUS VivoBook';
        $product1->description = 'Рабочий ноутбук 15.6 дюймов, 16 ГБ ОЗУ';
        $product1->price = 65000;
        $product1->weight = 1.7;
        $product1->warehouse = $warehouse1;

        $product2 = new Product();
        $product2->title = 'Монитор LG UltraGear';
        $product2->description = 'Игровой монитор 27 дюймов, 144 Гц';
        $product2->price = 28500;
        $product2->weight = 4.2;
        $product2->warehouse = $warehouse1;

        $product3 = new Product();
        $product3->title = 'Механическая клавиатура Keychron';
        $product3->description = 'Беспроводная клавиатура с подсветкой';
        $product3->price = 9200;
        $product3->weight = 0.85;
        $product3->warehouse = $warehouse2;

        $manager->persist($product1);
        $manager->persist($product2);
        $manager->persist($product3);

        $manager->flush();
    }
}
