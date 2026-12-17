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

    #[Route('/console/details/{id}', name: 'app_console_show', requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_USER')]
    public function detail(ConsoleRepository $consoleRepository, #[CurrentUser] User $user, int $id): Response
    {
        $console = $consoleRepository->findConsoleByIdForUser($id, $user);

        if ($console === null) {
            throw $this->createNotFoundException('Console non trouvée ou vous n\'avez pas accès à sa fiche.');
        }

        return $this->render('console/detail.html.twig', [
            'console' => $console,
            'imagePath' => $this->getLocalImagePath($console),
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
            $console->setAnneeSortie($anneeSortie !== null && $anneeSortie !== ''
                ? (int) $anneeSortie
                : null);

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

    #[Route('/console/edit/{id}', name: 'app_console_edit', requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_USER')]
    public function edit(
        ConsoleRepository $consoleRepository,
        EntityManagerInterface $em,
        #[CurrentUser] User $user,
        Request $request,
        int $id,
    ): Response {
        $console = $consoleRepository->findConsoleByIdForUser($id, $user);

        if ($console === null) {
            throw $this->createNotFoundException('Console non trouvée ou vous n\'avez pas la permission de la modifier.');
        }

        $form = $this->createForm(ConsoleType::class, $console);
        $form->get('etat')->setData($console->getEtats()->toArray());
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $anneeSortie = $form->get('anneeSortie')->getData();
            $console->setAnneeSortie($anneeSortie !== null && $anneeSortie !== ''
                ? (int) $anneeSortie
                : null);

            foreach ($console->getEtats()->toArray() as $etat) {
                $console->removeEtat($etat);
            }
            foreach ($form->get('etat')->getData() as $etat) {
                $console->addEtat($etat);
            }

            $imageFile = $form->get('imageFile')->getData();
            if ($imageFile !== null) {
                $filename = bin2hex(random_bytes(16)).'.'.$imageFile->guessExtension();
                $imageFile->move($this->getParameter('kernel.project_dir').'/public/img/consoles', $filename);

                $image = new Image();
                $image->setLien('/img/consoles/'.$filename);
                $em->persist($image);
                $console->setImage($image);
            }

            $em->flush();
            $this->addFlash('success', 'La console a été modifiée.');

            return $this->redirectToRoute('app_console');
        }

        return $this->render('console/edit.html.twig', [
            'console' => $console,
            'form' => $form,
            'imagePath' => $this->getLocalImagePath($console),
        ]);
    }

    #[Route('/console/remove/{id}', name: 'app_console_remove', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function remove(
        ConsoleRepository $consoleRepository,
        EntityManagerInterface $em,
        #[CurrentUser] User $user,
        Request $request,
        int $id,
    ): Response {
        if (!$this->isCsrfTokenValid('remove_console_'.$id, $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        $console = $consoleRepository->findConsoleByIdForUser($id, $user);

        if ($console === null) {
            throw $this->createNotFoundException('Console non trouvée dans votre collection.');
        }

        $user->removeConsole($console);
        $em->flush();

        $this->addFlash('success', 'La console a été retirée de votre collection.');

        return $this->redirectToRoute('app_console');
    }

    private function getLocalImagePath(Console $console): ?string
    {
        $imageUrl = $console->getImage()?->getLien();
        $imageUrlPath = is_string($imageUrl) ? parse_url($imageUrl, PHP_URL_PATH) : null;
        $filename = is_string($imageUrlPath) ? basename($imageUrlPath) : '';
        $localPath = 'img/consoles/'.$filename;

        if ($filename === '' || !is_file($this->getParameter('kernel.project_dir').'/public/'.$localPath)) {
            return null;
        }

        return $localPath;
    }
}
