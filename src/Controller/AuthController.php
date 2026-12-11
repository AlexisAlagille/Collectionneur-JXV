<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormError;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use App\Entity\User;
use App\Form\RegisterType;
use App\Repository\UserRepository;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

final class AuthController extends AbstractController
{
    #[Route(path: '/', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();

        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('auth/index.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('Déconnectée');
    }

    #[Route('/register', name: 'app_register')]
    public function register(EntityManagerInterface $em, Request $request, UserPasswordHasherInterface $passwordHasher, UserRepository $userRepository): Response
    {
        $user = new User();
        $form = $this->createForm(RegisterType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('password')->getData();

            if (!is_string($plainPassword) || '' === $plainPassword) {
                $form->get('password')->addError(new FormError('Veuillez saisir un mot de passe.'));
            } elseif ($userRepository->findOneBy(['email' => $user->getEmail()]) !== null) {
                $form->get('email')->addError(new FormError('Un compte existe déjà avec cette adresse e-mail.'));
            } else {
                $user->setPassword($passwordHasher->hashPassword($user, $plainPassword));
                $user->setRoles([User::ROLE_USER]);
                $em->persist($user);

                try {
                    $em->flush();
                } catch (UniqueConstraintViolationException) {
                    $form->get('email')->addError(new FormError('Un compte existe déjà avec cette adresse e-mail.'));
                }

                if ($form->get('email')->getErrors()->count() === 0) {
                    return $this->redirectToRoute('app_login');
                }
            }
        }

        return $this->render('auth/registration.html.twig', [
            'controller_name' => 'AuthController',
            'form' => $form->createView(),
        ]);
    }
}
