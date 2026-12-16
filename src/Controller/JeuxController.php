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

        foreach ($jeux as $jeu) {
            $imageUrl = $jeu->getImage()?->getLien();
            $imagePath = is_string($imageUrl) ? parse_url($imageUrl, PHP_URL_PATH) : null;
            $imageFilename = is_string($imagePath) ? basename($imagePath) : '';
            $localImagePath = 'img/jeux/'.$imageFilename;

            if (
                $jeu->getId() !== null
                && $imageFilename !== ''
                && is_file($this->getParameter('kernel.project_dir').'/public/'.$localImagePath)
            ) {
                $jeuImages[$jeu->getId()] = $localImagePath;
            }
        }

        return $this->render('jeux/index.html.twig', [
            'jeux' => $jeux,
            'jeuImages' => $jeuImages,
        ]);
    }
}
