<?php

namespace App\Controller;

use App\Service\ValidationErrorFormatter;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Post;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Throwable;

#[Route('/post')]
final class PostController extends AbstractController
{
    public function __construct(private readonly LoggerInterface $logger) {}

    #[Route('/new', name: 'app_post_new', methods: ['GET'])]
    public function new(): Response
    {
        return $this->render('post/index.html.twig', [
            'controller_name' => 'PostController',
        ]);
    }

    #[Route('/new', name: 'app_post_create', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $entityManager,
        ValidatorInterface $validator,
        ValidationErrorFormatter $errorFormater,
    ): Response {
        $title = $request->request->get('title');
        $content = $request->request->get('content');

        $post = new Post();
        $post->setTitle($title);
        $post->setContent($content);

        $valErrors = $validator->validate($post);

        if (count($valErrors) > 0) {
            return $this->render('post/index.html.twig', [
                'errors' => $errorFormater->format($valErrors),
            ]);
        }

        try {
            $entityManager->persist($post);
            $entityManager->flush();
        } catch (Throwable $e) {
            $this->logger->error('---------- ERROR ----------', [
                'error: ' => $e,
            ]);

            return $this->render('post/index.html.twig', [
                'errors' => ['Unkown error while creating the post.'],
            ]);
        }

        return $this->redirectToRoute('app_home');
    }
}
