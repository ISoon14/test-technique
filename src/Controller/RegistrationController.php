<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\SetPasswordFormType;
use App\Form\UserRegistrationFormType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(
        Request $request,
        EntityManagerInterface $em,
    ): Response
    {
        $user = new User();

        $form = $this->createForm(UserRegistrationFormType::class, $user);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $user->setRoles(['ROLE_USER']);
            $user->setIsApproved(false);
            $user->setValidationToken(bin2hex(random_bytes(32)));

            $em->persist($user);
            $em->flush();

            return $this->redirectToRoute('app_register_success', [
                'id' => $user->getId(),
            ]);
        }

        return $this->render('registration/register.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/register/success/{id}', name: 'app_register_success', requirements: ['id' => '\\d+'])]
    public function success(int $id): Response
    {
        return $this->render('registration/success.html.twig', [
            'userId' => $id,
        ]);
    }

    #[Route(
        '/register/validate/{token}',
        name: 'app_register_validate',
        requirements: ['token' => '[A-Fa-f0-9]{64}'],
        methods: ['GET', 'POST']
    )]
    public function validate(
        string $token,
        Request $request,
        UserRepository $userRepository,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $passwordHasher,
    ): Response
    {
        $user = $userRepository->findOneBy(['validationToken' => $token]);

        if (!$user) 
        {
            throw $this->createNotFoundException('Lien de validation invalide.');
        }

        if ($user->isApproved() && $user->getPasswordCreated() !== null)
        {
            return $this->redirectToRoute('app_login');
        }

        $form = $this->createForm(SetPasswordFormType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid())
        {
            $plainPassword = $form->get('plainPassword')->getData();

            $user->setPassword($passwordHasher->hashPassword($user, $plainPassword));
            $user->setIsApproved(true);
            $user->setPasswordCreated(new \DateTime());
            $user->setValidationToken(bin2hex(random_bytes(32)));
            $em->flush();

            return $this->redirectToRoute('app_login');
        }

        return $this->render('registration/set_password.html.twig', [
            'form' => $form->createView(),
            'user' => $user,
        ]);
    }
}