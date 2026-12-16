<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Image;
use App\Repository\ConsoleRepository;
use App\Repository\JeuxRepository;
use App\Form\JeuxType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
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

        // Trie par ordre naturel -> Commme ASC en SQL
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

    #[Route('/jeux/edit/{id}', name: 'app_jeux_edit')]
    #[IsGranted('ROLE_USER')]
    public function edit(
        #[CurrentUser] User $user,
        JeuxRepository $jeuxRepository,
        ConsoleRepository $consoleRepository,
        EntityManagerInterface $entityManager,
        int $id,
        Request $request,
    ): Response {
        $jeu = $jeuxRepository->findGameById($id, $user);

        if (!$jeu) {
            throw $this->createNotFoundException('Jeu non trouvé ou vous n\'avez pas la permission de le modifier.');
        }

        $form = $this->createForm(JeuxType::class, $jeu, [
            'console_choices' => $consoleRepository->findAll(),
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $anneeSortie = $form->get('anneeSortie')->getData();
            $jeu->setDateSortie($anneeSortie !== null && $anneeSortie !== ''
                ? new \DateTimeImmutable($anneeSortie.'-01-01')
                : null);

            $imageFile = $form->get('imageFile')->getData();
            if ($imageFile !== null) {
                $filename = bin2hex(random_bytes(16)).'.'.$imageFile->guessExtension();
                $imageFile->move($this->getParameter('kernel.project_dir').'/public/img/jeux', $filename);

                $image = new Image();
                $image->setLien('/img/jeux/'.$filename);
                $entityManager->persist($image);
                $jeu->setImage($image);
            }

            $entityManager->flush();
            $this->addFlash('success', 'Le jeu a été modifié.');

            return $this->redirectToRoute('app_jeux');
        }

        return $this->render('jeux/edit.html.twig', [
            'jeu' => $jeu,
            'form' => $form,
        ]);
    }
}
