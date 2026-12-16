<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\JeuxRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class JeuxController extends AbstractController
{
    #[Route('/jeux', name: 'app_jeux')]
    #[IsGranted('ROLE_USER')]
    public function show(#[CurrentUser] User $user, JeuxRepository $jeuxRepository): Response
    {
        $jeux = $jeuxRepository->findJeuxByUser($user);
        $jeuImages = [];
        $platforms = [];
        $genres = [];
        $states = [];

        foreach ($jeux as $jeu) {
            $imageUrl = $jeu->getImage()?->getLien();
            $imagePath = is_string($imageUrl) ? parse_url($imageUrl, PHP_URL_PATH) : null;
            $imageFilename = is_string($imagePath) ? basename($imagePath) : '';
            $localImagePath = 'img/jeux/'.$imageFilename;

            foreach ($jeu->getConsoles() as $console) {
                if ($console->getId() !== null) {
                    $platforms[$console->getId()] = $console->getNomConsole();
                }
            }

            $genre = $jeu->getTypeJeu();
            if ($genre !== null && $genre->getId() !== null) {
                $genres[$genre->getId()] = $genre->getNomType();
            }

            foreach ($jeu->getEtats() as $state) {
                if ($state->getId() !== null) {
                    $states[$state->getId()] = $state->getLibelleEtat();
                }
            }

            if (
                $jeu->getId() !== null
                && $imageFilename !== ''
                && is_file($this->getParameter('kernel.project_dir').'/public/'.$localImagePath)
            ) {
                $jeuImages[$jeu->getId()] = $localImagePath;
            }
        }

        asort($platforms, SORT_NATURAL | SORT_FLAG_CASE);
        asort($genres, SORT_NATURAL | SORT_FLAG_CASE);
        asort($states, SORT_NATURAL | SORT_FLAG_CASE);

        return $this->render('jeux/index.html.twig', [
            'jeux' => $jeux,
            'jeuImages' => $jeuImages,
            'platforms' => $platforms,
            'genres' => $genres,
            'states' => $states,
        ]);
    }
}
