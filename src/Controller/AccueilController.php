<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\ConsoleRepository;
use App\Repository\JeuxRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class AccueilController extends AbstractController
{
    #[Route('/accueil', name: 'app_accueil')]
    #[IsGranted('ROLE_USER')]
    public function index(
        #[CurrentUser] User $user,
        JeuxRepository $jeuxRepository,
        ConsoleRepository $consoleRepository,
    ): Response
    {
        $games = $jeuxRepository->findGamesByUserSortedByTime($user);
        $consoles = $consoleRepository->findConsoleByUser($user);
        $lastGames = array_slice($games, 0, 3);
        $gameImages = [];
        $manufacturers = [];
        $oldestCollectionDate = null;

        foreach ($lastGames as $game) {
            $imageUrl = $game->getImage()?->getLien();
            $imagePath = is_string($imageUrl) ? parse_url($imageUrl, PHP_URL_PATH) : null;
            $imageFilename = is_string($imagePath) ? basename($imagePath) : '';
            $localImagePath = 'img/jeux/'.$imageFilename;

            if ('' !== $imageFilename && is_file($this->getParameter('kernel.project_dir').'/public/'.$localImagePath)) {
                $gameImages[$game->getId()] = $localImagePath;
            }
        }

        foreach ($consoles as $console) {
            $manufacturerId = $console->getFabricant()?->getId();

            if ($manufacturerId !== null) {
                $manufacturers[$manufacturerId] = true;
            }
        }

        foreach (array_merge($games, $consoles) as $piece) {
            $collectionDate = $piece->getDateMiseEnCollection();

            if ($collectionDate !== null && ($oldestCollectionDate === null || $collectionDate < $oldestCollectionDate)) {
                $oldestCollectionDate = $collectionDate;
            }
        }

        return $this->render('accueil/index.html.twig', [
            'lastGames' => $lastGames,
            'gameImages' => $gameImages,
            'gamesCount' => count($games),
            'consolesCount' => count($consoles),
            'manufacturersCount' => count($manufacturers),
            'oldestCollectionYear' => $oldestCollectionDate?->format('Y'),
        ]);
    }
}
