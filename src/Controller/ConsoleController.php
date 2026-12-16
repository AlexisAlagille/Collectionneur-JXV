<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Entity\User;
use App\Repository\ConsoleRepository;

final class ConsoleController extends AbstractController
{
    #[Route('/console', name: 'app_console')]
    #[IsGranted('ROLE_USER')]
    public function show(ConsoleRepository $consoleRepository, #[CurrentUser] User $user): Response
    {
        $consoles = $consoleRepository->findConsoleByUser($user);

        return $this->render('console/index.html.twig', [
            'consoles' => $consoles,
        ]);
    }
}
