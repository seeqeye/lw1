<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MovieController extends AbstractController
{
    private array $movies = [
        [
            'id' => 1,
            'title' => 'Inception',
            'year' => 2010,
            'description' => 'Профессиональный вор внедряется в сны людей, чтобы красть секреты из их подсознания.'
        ],
        [
            'id' => 2,
            'title' => 'Interstellar',
            'year' => 2014,
            'description' => 'Команда исследователей отправляется сквозь червоточину в космосе в поисках нового дома для человечества.'
        ],
        [
            'id' => 3,
            'title' => 'The Matrix',
            'year' => 1999,
            'description' => 'Хакер Нео узнаёт, что привычный мир — это компьютерная симуляция, созданная машинами.'
        ],
        [
            'id' => 4,
            'title' => 'The Dark Knight',
            'year' => 2008,
            'description' => 'Бэтмен сталкивается с Джокером, который погружает Готэм в полный хаос.'
        ],
    ];

    #[Route('/movies', name: 'movie_index')]
    public function index(): Response
    {
        return $this->render('movie/index.html.twig', [
            'movies' => $this->movies,
        ]);
    }

    #[Route('/movies/random', name: 'movie_random')]
    public function random(): Response
    {
        $randomIndex = array_rand($this->movies);
        $randomMovie = $this->movies[$randomIndex];

        return $this->render('movie/show.html.twig', [
            'movie' => $randomMovie,
        ]);
    }

    #[Route('/movies/{id}', name: 'movie_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $foundMovie = null;

        foreach ($this->movies as $movie) {
            if ($movie['id'] === $id) {
                $foundMovie = $movie;
                break;
            }
        }

        if ($foundMovie === null) {
            throw $this->createNotFoundException('Фильм не найден');
        }

        return $this->render('movie/show.html.twig', [
            'movie' => $foundMovie,
        ]);
    }
}
