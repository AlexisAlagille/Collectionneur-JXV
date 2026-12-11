<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ConsoleRepository;

final class ConsoleController extends AbstractController
{
    #[Route('/console', name: 'app_console')]
    public function Show(ConsoleRepository $consoleRepository): Response
    {
        $consoles = $consoleRepository->findConsoleByUser($this->getUser());

        return $this->render('console/index.html.twig', [
            'controller_name' => 'ConsoleController',
            'consoles' => $consoles,
        ]);
    }
}
