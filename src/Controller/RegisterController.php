<?php

namespace App\Controller;

use App\Dto\RegisterDto;
use App\Entity\User;
use App\Service\ValidationErrorFormatter;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Throwable;

#[Route('/register')]
final class RegisterController extends AbstractController
{
    public function __construct(private readonly LoggerInterface $logger) {}

    #[Route('', name: 'app_register', methods: ['GET'])]
    public function new(): Response
    {
        return $this->render('register/index.html.twig');
    }

    #[Route('', name: 'app_register_create', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher,
        ValidatorInterface $validator,
        ValidationErrorFormatter $errorFormater,
    ): Response {
        $submittedToken = (string) $request->request->get('_token');

        if (!$this->isCsrfTokenValid('register-token', $submittedToken)) {
            throw $this->createAccessDeniedException('CSRF token is invalid.');
        }

        $dto = new RegisterDto(
            $request->request->get('username'),
            $request->request->get('password'),
            $request->request->get('confirmPassword'),
        );

        $user = new User();
        $user->setUsername($dto->username);
        $passwordHash = $passwordHasher->hashPassword($user, $dto->password);
        $user->setPassword($passwordHash);

        $valErrors = $validator->validate($dto);
        $valErrors->addAll($validator->validate($user));

        if (count($valErrors) > 0) {
            return $this->render('register/index.html.twig', [
                'errors' => $errorFormater->format($valErrors),
                'oldInputs' => $dto,
            ]);
        }

        try {
            $entityManager->persist($user);
            $entityManager->flush();
        } catch (Throwable $e) {
            $this->logger->error('---------- ERROR ----------', [
                'error: ' => $e,
            ]);

            return $this->render('register/index.html.twig', [
                'errors' => ['Unkown error while creating the post.'],
                'oldInputs' => $dto,
            ]);
        }

        return $this->redirectToRoute('app_login');
    }
}
