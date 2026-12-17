<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Image;
use App\Entity\Jeux;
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

            $localImagePath = $this->getLocalImagePath($jeu);
            if ($jeu->getId() !== null && $localImagePath !== null) {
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

    #[Route('/jeux/details/{id}', name: 'app_jeux_show', requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_USER')]
    public function detail(#[CurrentUser] User $user, JeuxRepository $jeuxRepository, int $id): Response
    {
        $jeu = $jeuxRepository->findGameById($id, $user);

        if (!$jeu) {
            throw $this->createNotFoundException('Jeu non trouvé ou vous n\'avez pas accès à sa fiche.');
        }

        return $this->render('jeux/detail.html.twig', [
            'jeu' => $jeu,
            'imagePath' => $this->getLocalImagePath($jeu),
        ]);
    }

    #[Route('/jeux/add', name: 'app_jeux_add')]
    #[IsGranted('ROLE_USER')]
    public function add(
        EntityManagerInterface $entityManager,
        #[CurrentUser] User $user,
        Request $request,
    ): Response {
        $jeu = new Jeux();
        $form = $this->createForm(JeuxType::class, $jeu);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $jeu->setDateMiseEnCollection(new \DateTimeImmutable());

            $anneeSortie = $form->get('anneeSortie')->getData();
            if ($anneeSortie !== null && $anneeSortie !== '') {
                $jeu->setAnneeSortie((int) $anneeSortie);
            }

            $imageFile = $form->get('imageFile')->getData();
            if ($imageFile !== null) {
                $extension = $imageFile->guessExtension();
                $filename = bin2hex(random_bytes(16)).'.'.$imageFile->guessExtension();
                $imageFile->move($this->getParameter('kernel.project_dir').'/public/img/jeux', $filename);

                $image = new Image();
                $image->setLien('/img/jeux/'.$filename);
                $entityManager->persist($image);
                $jeu->setImage($image);
            }

            $jeu->addCollectionneur($user);
            $entityManager->persist($jeu);
            $entityManager->flush();

            $this->addFlash('success', 'Le jeu a été ajouté à votre collection.');
            return $this->redirectToRoute('app_jeux');
        }

        return $this->render('jeux/add.html.twig', [
            'jeu' => $jeu,
            'form' => $form,
        ]);
    }

    #[Route('/jeux/edit/{id}', name: 'app_jeux_edit')]
    #[IsGranted('ROLE_USER')]
    public function edit(
        #[CurrentUser] User $user,
        JeuxRepository $jeuxRepository,
        EntityManagerInterface $entityManager,
        int $id,
        Request $request,
    ): Response {
        $jeu = $jeuxRepository->findGameById($id, $user);

        if (!$jeu) {
            throw $this->createNotFoundException('Jeu non trouvé ou vous n\'avez pas la permission de le modifier.');
        }

        foreach ($jeu->getEtats()->toArray() as $etat) {
            if (strcasecmp((string) $etat->getLibelleEtat(), 'console') === 0) {
                $jeu->removeEtat($etat);
            }
        }

        $form = $this->createForm(JeuxType::class, $jeu);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $anneeSortie = $form->get('anneeSortie')->getData();
            $jeu->setAnneeSortie($anneeSortie !== null && $anneeSortie !== ''
                ? (int) $anneeSortie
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

    #[Route('/jeux/remove/{id}', name: 'app_jeux_remove', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function remove(
        #[CurrentUser] User $user,
        JeuxRepository $jeuxRepository,
        EntityManagerInterface $entityManager,
        Request $request,
        int $id,
    ): Response {
        if (!$this->isCsrfTokenValid('remove_game_'.$id, $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        $jeu = $jeuxRepository->findGameById($id, $user);

        if ($jeu === null) {
            throw $this->createNotFoundException('Jeu non trouvé dans votre collection.');
        }

        $user->removeJeu($jeu);
        $entityManager->flush();

        $this->addFlash('success', 'Le jeu a été retiré de votre collection.');

        return $this->redirectToRoute('app_jeux');
    }

    private function getLocalImagePath(Jeux $jeu): ?string
    {
        $imageUrl = $jeu->getImage()?->getLien();
        $imageUrlPath = is_string($imageUrl) ? parse_url($imageUrl, PHP_URL_PATH) : null;
        $filename = is_string($imageUrlPath) ? basename($imageUrlPath) : '';
        $localPath = 'img/jeux/'.$filename;

        if ($filename === '' || !is_file($this->getParameter('kernel.project_dir').'/public/'.$localPath)) {
            return null;
        }

        return $localPath;
    }
}
