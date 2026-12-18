<?php

namespace App\Controller;

use App\Entity\Game;
use App\Entity\Genre;
use App\Entity\Platform;
use App\Form\GameType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/games')]
class GameController extends AbstractController
{
    // READ: Список всех игр
    #[Route('', name: 'game_index', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        $this->seedReferencesIfEmpty($em);

        $games = $em->getRepository(Game::class)->findBy([], ['id' => 'DESC']);

        return $this->render('game/index.html.twig', [
            'games' => $games,
        ]);
    }

    // CREATE: Добавление новой игры
    #[Route('/new', name: 'game_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $this->seedReferencesIfEmpty($em);

        $game = new Game();
        $form = $this->createForm(GameType::class, $game);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile|null $imageFile */
            $imageFile = $form->get('imageFile')->getData();
            if ($imageFile) {
                $game->imageName = $this->uploadImage($imageFile);
            }

            $em->persist($game);
            $em->flush();

            $this->addFlash('success', 'Игра успешно добавлена в каталог!');
            return $this->redirectToRoute('game_index');
        }

        if ($form->isSubmitted() && !$form->isValid()) {
            $this->addFlash('danger', 'Ошибка валидации! Проверьте правильность заполнения полей.');
        }

        return $this->render('game/form.html.twig', [
            'form' => $form,
            'pageTitle' => 'Добавить игру',
        ]);
    }

    // READ: Просмотр одной игры
    #[Route('/{id}', name: 'game_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Game $game): Response
    {
        return $this->render('game/show.html.twig', [
            'game' => $game,
        ]);
    }

    // UPDATE: Редактирование игры
    #[Route('/{id}/edit', name: 'game_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Request $request, Game $game, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(GameType::class, $game);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile|null $imageFile */
            $imageFile = $form->get('imageFile')->getData();
            if ($imageFile) {
                // Удаляем старый файл с диска, если он был
                $this->deleteImageFile($game->imageName);
                $game->imageName = $this->uploadImage($imageFile);
            }

            $em->flush();

            $this->addFlash('success', 'Данные игры успешно обновлены!');
            return $this->redirectToRoute('game_index');
        }

        if ($form->isSubmitted() && !$form->isValid()) {
            $this->addFlash('danger', 'Не удалось сохранить изменения. Исправьте ошибки в форме.');
        }

        return $this->render('game/form.html.twig', [
            'form' => $form,
            'pageTitle' => 'Редактировать: ' . $game->title,
        ]);
    }

    // DELETE: Удаление игры и её файла с диска
    #[Route('/{id}/delete', name: 'game_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Game $game, EntityManagerInterface $em): Response
    {
        $this->deleteImageFile($game->imageName);

        $em->remove($game);
        $em->flush();

        $this->addFlash('warning', 'Игра и её обложка были удалены из системы.');
        return $this->redirectToRoute('game_index');
    }

    // Загрузка файла в public/uploads/games
    private function uploadImage(UploadedFile $file): string
    {
        $uploadDir = $this->getParameter('kernel.project_dir') . '/public/uploads/games';
        $newFilename = uniqid('game_') . '.' . $file->guessExtension();
        $file->move($uploadDir, $newFilename);

        return $newFilename;
    }

    // Удаление файла с диска
    private function deleteImageFile(?string $filename): void
    {
        if (!$filename) {
            return;
        }

        $filePath = $this->getParameter('kernel.project_dir') . '/public/uploads/games/' . $filename;
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    // Автоматически добавляет жанры и платформы в БД при первом заходе
    private function seedReferencesIfEmpty(EntityManagerInterface $em): void
    {
        if ($em->getRepository(Genre::class)->count([]) === 0) {
            foreach (['RPG', 'Шутер', 'Стратегия', 'Приключения', 'Гонки'] as $name) {
                $genre = new Genre();
                $genre->name = $name;
                $em->persist($genre);
            }
            $em->flush();
        }

        if ($em->getRepository(Platform::class)->count([]) === 0) {
            foreach (['PC', 'PlayStation 5', 'Xbox Series X', 'Nintendo Switch'] as $name) {
                $platform = new Platform();
                $platform->name = $name;
                $em->persist($platform);
            }
            $em->flush();
        }
    }
}
