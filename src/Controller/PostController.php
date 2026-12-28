<?php

namespace App\Controller;

use App\Service\ValidationErrorFormatter;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Post;
use App\Service\ImageManager;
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
        return $this->render('post/editor.html.twig', [
            'controller_name' => 'PostController',
        ]);
    }

    #[Route('/new', name: 'app_post_create', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $entityManager,
        ValidatorInterface $validator,
        ValidationErrorFormatter $errorFormater,
        ImageManager $imageManager,
    ): Response {
        $submittedToken = (string) $request->request->get('_token');

        if (!$this->isCsrfTokenValid('create-post-token', $submittedToken)) {
            throw $this->createAccessDeniedException('CSRF token is invalid.');
        }

        $title = $request->request->get('title');
        $content = $request->request->get('content');
        $file = $request->files->get('image');

        $post = new Post();
        $post->setTitle($title);
        $post->setContent($content);

        if (isset($file)) {
            $imageName = $imageManager->upload($file);
            $post->setImageName($imageName);
        }

        $valErrors = $validator->validate($post);

        if (count($valErrors) > 0) {
            return $this->render('post/editor.html.twig', [
                'errors' => $errorFormater->format($valErrors),
                'oldInputs' => ['title' => $title, 'content' => $content],
            ]);
        }

        try {
            $entityManager->persist($post);
            $entityManager->flush();
        } catch (Throwable $e) {
            $this->logger->error('---------- ERROR ----------', [
                'error: ' => $e,
            ]);

            return $this->render('post/editor.html.twig', [
                'errors' => ['Unkown error while creating the post.'],
                'oldInputs' => ['title' => $title, 'content' => $content],
            ]);
        }

        return $this->redirectToRoute('app_home');
    }

    #[Route('/edit/{id}', name: 'app_post_edit', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function edit(Post $post): Response
    {
        return $this->render('post/editor.html.twig', ['post' => $post]);
    }

    #[Route(
        '/edit/{id}',
        name: 'app_post_update',
        requirements: ['id' => '\d+'],
        methods: ['POST'],
    )]
    public function update(
        EntityManagerInterface $entityManager,
        Post $post,
        Request $request,
        ValidatorInterface $validator,
        ValidationErrorFormatter $errorFormater,
        ImageManager $imageManager,
    ): Response {
        $title = $request->request->get('title');
        $content = $request->request->get('content');
        $file = $request->files->get('image');

        if (!isset($post)) {
            throw $this->createNotFoundException('Post not found.');
        }

        $post->setTitle($title);
        $post->setContent($content);

        $valErrors = $validator->validate($post);

        if (count($valErrors) > 0) {
            return $this->render('post/editor.html.twig', [
                'errors' => $errorFormater->format($valErrors),
                'oldInputs' => ['title' => $title, 'content' => $content],
            ]);
        }

        $currentImage = $post->getImageName();
        $post->setImageName(null);
        $imageManager->delete($currentImage);

        if (isset($file)) {
            $imageName = $imageManager->upload($file);
            $post->setImageName($imageName);
        }

        try {
            $entityManager->flush();
        } catch (Throwable $e) {
            $this->logger->error('---------- ERROR ----------', [
                'error: ' => $e,
            ]);

            return $this->render('post/editor.html.twig', [
                'errors' => ['Unkown error while updating the post.'],
                'oldInputs' => ['title' => $title, 'content' => $content],
            ]);
        }

        return $this->redirectToRoute('app_home');
    }

    #[Route('/{id}', name: 'app_post', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function index(Post $post): Response
    {
        return $this->render('post/index.html.twig', [
            'post' => $post,
        ]);
    }
}
