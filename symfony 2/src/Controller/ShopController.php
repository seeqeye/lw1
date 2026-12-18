<?php

namespace App\Controller;

use App\Entity\Book;
use App\Entity\Customer;
use App\Entity\Order;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ShopController extends AbstractController
{
    #[Route('/shop/seed', name: 'book_shop_seed')]
    public function seed(EntityManagerInterface $entityManager): Response
    {
        // Если данные уже есть, не дублируем
        if ($entityManager->getRepository(Customer::class)->count([]) > 0) {
            return $this->redirectToRoute('book_shop');
        }

        $book1 = new Book('Гарри Поттер и философский камень', 850);
        $book2 = new Book('Чистый код (Роберт Мартин)', 2400);
        $book3 = new Book('Мастер и Маргарита', 650);
        $book4 = new Book('Властелин колец: Подарочное издание', 4900);
        $book5 = new Book('1984', 500);

        foreach ([$book1, $book2, $book3, $book4, $book5] as $book) {
            $entityManager->persist($book);
        }

        $customer1 = new Customer('Алексей Смирнов', 'alex@mail.ru');
        $customer2 = new Customer('Мария Иванова', 'maria@gmail.com');
        $customer3 = new Customer('Дмитрий Козлов', 'dima@yandex.ru');
        $customer4 = new Customer('Елена Новикова', 'elena@mail.ru');

        foreach ([$customer1, $customer2, $customer3, $customer4] as $customer) {
            $entityManager->persist($customer);
        }

        $orders = [
            new Order($customer1, [$book1, $book3]), // 1500
            new Order($customer1, [$book2]),         // 2400
            new Order($customer2, [$book4, $book1]), // 5750
            new Order($customer3, [$book5]),         // 500
            new Order($customer4, [$book2, $book3]), // 3050
        ];

        foreach ($orders as $order) {
            $entityManager->persist($order);
        }

        $entityManager->flush();

        return $this->redirectToRoute('book_shop');
    }

    #[Route('/shop', name: 'book_shop')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $customers = $entityManager->getRepository(Customer::class)->findAll();
        $orders = $entityManager->getRepository(Order::class)->findAll();

        // 1. Люди и сколько раз каждый покупал
        $customersStats = [];
        // 3. Подготовка статистики для Топ-3 клиентов
        $spendingStats = [];

        foreach ($customers as $customer) {
            $ordersCount = $customer->orders->count();
            $totalSpent = 0.0;

            foreach ($customer->orders as $order) {
                $totalSpent += $order->getTotalPrice();
            }

            $customersStats[] = [
                'customer' => $customer,
                'ordersCount' => $ordersCount,
            ];

            $spendingStats[] = [
                'customer' => $customer,
                'totalSpent' => round($totalSpent, 2),
            ];
        }

        usort($spendingStats, fn($a, $b) => $b['totalSpent'] <=> $a['totalSpent']);
        $topCustomers = array_slice($spendingStats, 0, 3);

        // 4. Средний чек
        $averageOrder = 0.0;
        if (!empty($orders)) {
            $allOrdersSum = 0.0;
            foreach ($orders as $order) {
                $allOrdersSum += $order->getTotalPrice();
            }
            $averageOrder = round($allOrdersSum / count($orders), 2);
        }

        // 5. Самая дорогая книга (берём из MySQL с сортировкой по цене)
        $mostExpensiveBook = $entityManager->getRepository(Book::class)
            ->findOneBy([], ['price' => 'DESC']);

        return $this->render('shop/index.html.twig', [
            'customersStats' => $customersStats,
            'orders' => $orders,
            'topCustomers' => $topCustomers,
            'averageOrder' => $averageOrder,
            'mostExpensiveBook' => $mostExpensiveBook,
        ]);
    }
}
