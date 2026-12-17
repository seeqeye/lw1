<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\ParkingSession;
use App\Subscription;

echo "=== 1. Проверка ParkingSession ===" . PHP_EOL;

// Машина заехала 2 часа 30 минут назад и уже выехала
$session1 = new ParkingSession(
    new DateTime('-150 minutes'),
    new DateTime('now')
);
echo "Завершённая парковка: {$session1->getDurationMinutes()} мин. | К оплате: {$session1->calculatePrice(100)} руб." . PHP_EOL;

// Машина заехала 45 минут назад и ещё стоит (endedAt = null)
$session2 = new ParkingSession(new DateTime('-45 minutes'));
echo "Текущая парковка: {$session2->getDurationMinutes()} мин. | К оплате: {$session2->calculatePrice(100)} руб." . PHP_EOL;


echo PHP_EOL . "=== 2. Проверка Subscription ===" . PHP_EOL;

// Активная подписка (истекает через 10 дней)
$sub1 = new Subscription(new DateTime('-20 days'), new DateTime('+10 days'));
echo "Подписка 1 истекла? " . ($sub1->isExpired() ? 'Да' : 'Нет') . PHP_EOL;
echo "Осталось дней: " . $sub1->getRemainingDays() . PHP_EOL;

$sub1->extend(5);
echo "Продлили на 5 дней. Теперь осталось дней: " . $sub1->getRemainingDays() . PHP_EOL;

echo "---" . PHP_EOL;

// Истёкшая подписка (закончилась 3 дня назад)
$sub2 = new Subscription(new DateTime('-33 days'), new DateTime('-3 days'));
echo "Подписка 2 истекла? " . ($sub2->isExpired() ? 'Да' : 'Нет') . PHP_EOL;
echo "Осталось дней: " . $sub2->getRemainingDays() . PHP_EOL;

$sub2->extend(7);
echo "Продлили на 7 дней. Теперь истекла? " . ($sub2->isExpired() ? 'Да' : 'Нет') . " | Осталось дней: " . $sub2->getRemainingDays() . PHP_EOL;
