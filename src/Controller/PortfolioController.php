<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\ProjectCatalog;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PortfolioController extends AbstractController
{
    public function __construct(
        private readonly ProjectCatalog $catalog,
    ) {
    }

    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('portfolio/index.html.twig', [
            'profile' => $this->catalog->getProfile(),
            'skills' => $this->catalog->getSkills(),
            'experience' => $this->catalog->getExperience(),
            'projects' => $this->catalog->getAll(),
        ]);
    }

    #[Route('/tfe', name: 'app_tfe', methods: ['GET'])]
    public function tfe(): Response
    {
        return $this->redirectToRoute('app_project_show', [
            'slug' => 'chalet-location',
        ]);
    }

    #[Route('/projets/{slug}', name: 'app_project_show', methods: ['GET'])]
    public function show(string $slug): Response
    {
        $project = $this->catalog->findBySlug($slug);
        if (null === $project) {
            throw $this->createNotFoundException(sprintf('Projet « %s » introuvable.', $slug));
        }

        return $this->render('portfolio/project_show.html.twig', [
            'profile' => $this->catalog->getProfile(),
            'project' => $project,
            'nextProject' => $this->catalog->findNext($slug),
        ]);
    }
}
