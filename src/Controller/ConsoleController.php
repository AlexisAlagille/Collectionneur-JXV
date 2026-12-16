<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Entity\User;
use App\Repository\ConsoleRepository;
use Symfony\Component\HttpFoundation\Request;
use App\Entity\Console;
use App\Entity\Image;
use App\Form\ConsoleType;
use Doctrine\ORM\EntityManagerInterface;
final class ConsoleController extends AbstractController
{
    #[Route('/console', name: 'app_console')]
    #[IsGranted('ROLE_USER')]
    public function show(ConsoleRepository $consoleRepository, #[CurrentUser] User $user): Response
    {
        $consoles = $consoleRepository->findConsoleByUser($user);
        $manufacturers = $consoleRepository->findManufacturersByUser($user);
        $types = $consoleRepository->findTypesByUser($user);

        return $this->render('console/index.html.twig', [
            'consoles' => $consoles,
            'manufacturers' => $manufacturers,
            'consoleTypes' => $types,
        ]);
    }

    #[Route('/console/add', name: 'app_console_add')]
    #[IsGranted('ROLE_USER')]
    public function add(EntityManagerInterface $em, #[CurrentUser] User $user, Request $request): Response
    {
        $console = new Console();
        $form = $this->createForm(ConsoleType::class, $console);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $console->setDateMiseEnCollection(new \DateTimeImmutable());

            $anneeSortie = $form->get('anneeSortie')->getData();
            if ($anneeSortie !== null && $anneeSortie !== '') {
                $console->setDateSortie(new \DateTimeImmutable($anneeSortie.'-01-01'));
            }

            foreach ($form->get('etat')->getData() as $etat) {
                $console->addEtat($etat);
            }

            $imageFile = $form->get('imageFile')->getData();
            if ($imageFile !== null) {
                $extension = $imageFile->guessExtension();
                $filename = bin2hex(random_bytes(16)).'.'.$extension;
                $imageFile->move($this->getParameter('kernel.project_dir').'/public/img/consoles', $filename);

                $image = new Image();
                $image->setLien('/img/consoles/'.$filename);
                $em->persist($image);
                $console->setImage($image);
            }

            $console->addCollectionneur($user);
            $em->persist($console);
            $em->flush();

            $this->addFlash('success', 'La console a été ajoutée à votre collection.');
            return $this->redirectToRoute('app_console');
        }

        return $this->render('console/add.html.twig', [
            'console' => $console,
            'form' => $form,
        ]);
    }
}
