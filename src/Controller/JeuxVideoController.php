<?php

namespace App\Controller;

use App\Entity\Console;
use App\Entity\User;
use App\Repository\JeuxRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class JeuxVideoController extends AbstractController
{
    #[Route('/jeux', name: 'app_jeux')]
    #[Route('/jeux/video', name: 'app_jeux_video')]
    public function index(
        JeuxRepository $jeuxRepository,
    ): Response
    {
        $user = $this->getUser();
        $jeux = $user instanceof User
            ? $jeuxRepository->findForCollection($user)
            : [];

        return $this->render('jeux_video/index.html.twig', [
            'jeux' => $jeux,
            'is_authenticated' => $user instanceof User,
        ]);
    }
}
