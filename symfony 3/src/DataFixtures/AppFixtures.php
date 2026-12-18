<?php

namespace App\DataFixtures;

use App\Entity\Game;
use App\Entity\Genre;
use App\Entity\Platform;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // 1. Создаем жанры
        $rpg = new Genre();
        $rpg->name = 'RPG';

        $shooter = new Genre();
        $shooter->name = 'Шутер';

        $strategy = new Genre();
        $strategy->name = 'Стратегия';

        $adventure = new Genre();
        $adventure->name = 'Приключения';

        foreach ([$rpg, $shooter, $strategy, $adventure] as $genre) {
            $manager->persist($genre);
        }

        // 2. Создаем платформы
        $pc = new Platform();
        $pc->name = 'PC';

        $ps5 = new Platform();
        $ps5->name = 'PlayStation 5';

        $xbox = new Platform();
        $xbox->name = 'Xbox Series X';

        $switch = new Platform();
        $switch->name = 'Nintendo Switch';

        foreach ([$pc, $ps5, $xbox, $switch] as $platform) {
            $manager->persist($platform);
        }

        // 3. Создаем 3 тестовые игры
        $game1 = new Game();
        $game1->title = 'The Witcher 3: Wild Hunt';
        $game1->description = 'Ролевая игра в открытом фэнтезийном мире о ведьмаке Геральте из Ривии.';
        $game1->releaseYear = 2015;
        $game1->rating = 9.8;
        $game1->genre = $rpg;
        $game1->platform = $pc;

        $game2 = new Game();
        $game2->title = 'Cyberpunk 2077';
        $game2->description = 'Приключенческий боевик в мегаполисе Найт-Сити, одержимом властью и модификациями тела.';
        $game2->releaseYear = 2020;
        $game2->rating = 8.7;
        $game2->genre = $rpg;
        $game2->platform = $ps5;

        $game3 = new Game();
        $game3->title = 'Civilization VI';
        $game3->description = 'Пошаговая стратегия, в которой нужно построить империю, способную выдержать испытание временем.';
        $game3->releaseYear = 2016;
        $game3->rating = 9.0;
        $game3->genre = $strategy;
        $game3->platform = $pc;

        foreach ([$game1, $game2, $game3] as $game) {
            $manager->persist($game);
        }

        $manager->flush();
    }
}
