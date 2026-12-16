<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\Project;

final class ProjectCatalog
{
    /**
     * @return array{
     *     name: string,
     *     handle: string,
     *     location: string,
     *     school: string,
     *     email: string,
     *     phoneDisplay: string,
     *     phoneHref: string,
     *     heroLines: string[],
     *     aboutTitle: string,
     *     aboutParagraphs: string[],
     *     githubProfile: string,
     *     githubRepos: string,
     *     linkedinUrl: string
     * }
     */
    public function getProfile(): array
    {
        return [
            'name' => 'Simon Van Geel',
            'handle' => 'Simon-Van-Geel',
            'location' => 'Namur & Philippeville, Belgique',
            'school' => 'EAFC Namur-Cadets',
            'email' => 'simvangeel@gmail.com',
            'phoneDisplay' => '+32 496 08 75 99',
            'phoneHref' => '+32496087599',
            'heroLines' => [
                'Simon Van Geel.',
                'Développeur Web Full-Stack.',
                'Namur, Belgique.',
            ],
            'aboutTitle' => 'Concevoir des applications web fiables, de A à Z.',
            'aboutParagraphs' => [
                'Développeur web full-stack orienté <strong>Symfony et Vue.js</strong>, je conçois des applications robustes, maintenables et pensées pour leurs utilisateurs.',
                'Diplômé de l’EAFC Namur-Cadets (2026), j’ai mis mes compétences en pratique lors de mon stage à la <strong>Province de Namur</strong>, où j’ai développé de A à Z le nouvel annuaire du personnel et son organigramme, intégrés à SharePoint. J’interviens aussi bien sur l’architecture back-end que sur l’interface, avec une attention particulière portée à la clarté du code.',
            ],
            'githubProfile' => 'https://github.com/Simon-Van-Geel',
            'githubRepos' => 'https://github.com/Simon-Van-Geel?tab=repositories',
            'linkedinUrl' => 'https://www.linkedin.com/in/simon-van-geel-4288a1433/',
        ];
    }

    /**
     * @return array<int, array{title: string, items: string[]}>
     */
    public function getSkills(): array
    {
        return [
            [
                'title' => 'Back-end',
                'items' => [
                    'PHP / Symfony',
                    'SQL / MySQL (Doctrine ORM)',
                    'API REST',
                    'Stripe (API & Webhooks)',
                ],
            ],
            [
                'title' => 'Front-end',
                'items' => [
                    'JavaScript / Vue.js',
                    'Twig',
                    'Hotwire (Turbo / Stimulus)',
                    'HTML / CSS (Bootstrap, SCSS)',
                ],
            ],
            [
                'title' => 'Outils & Env.',
                'items' => [
                    'Git / GitHub & GitHub Actions',
                    'Symfony CLI / Apache',
                    'Intégration SharePoint',
                ],
            ],
            [
                'title' => 'Langues',
                'items' => [
                    'Français (langue maternelle) · Anglais (professionnel)',
                ],
            ],
        ];
    }

    /**
     * @return Project[]
     */
    public function getAll(): array
    {
        return [
            $this->buildChaletProject(),
            $this->buildGalleryProject(),
        ];
    }

    public function getFeatured(): Project
    {
        return $this->buildChaletProject();
    }

    public function findBySlug(string $slug): ?Project
    {
        foreach ($this->getAll() as $project) {
            if ($project->slug === $slug) {
                return $project;
            }
        }

        return null;
    }

    public function findNext(string $currentSlug): Project
    {
        $all = $this->getAll();
        foreach ($all as $index => $project) {
            if ($project->slug === $currentSlug) {
                return $all[($index + 1) % count($all)];
            }
        }

        return $all[0];
    }

    private function buildChaletProject(): Project
    {
        return new Project(
            slug: 'chalet-location',
            title: 'Chalet Gérardmer',
            contextLabel: 'Travail de Fin d’Études · EAFC Namur-Cadets (2026)',
            featured: true,
            githubUrl: 'https://github.com/Simon-Van-Geel/chalet-location',
            summary: 'Plateforme de réservation pour un chalet modulable dans les Vosges. Gestion dynamique des disponibilités par étage ou chalet complet, paiement en ligne via Stripe et notifications automatisées.',
            storyTitle: 'Louer un étage ou tout le chalet.',
            storyBody: 'Pour mon Travail de Fin d’Études à l’EAFC Namur-Cadets, j’ai imaginé une plateforme complète pour un chalet situé à Gérardmer. Le visiteur découvre les espaces en photos, consulte les activités de la région, vérifie les disponibilités en direct et réserve son séjour en versant un acompte, tandis que le propriétaire gère le planning et les tarifs depuis son espace dédié.',
            highlights: [
                'Réservation au choix : rez-de-chaussée, 1er étage ou chalet complet',
                'Calendrier des disponibilités et calcul automatique selon les saisons',
                'Paiement en ligne sécurisé (acompte puis solde) et confirmation par e-mail',
                'Galerie photo du chalet, avis clients et activités dans les Vosges',
            ],
            tools: ['Symfony', 'Vue.js', 'Stripe', 'MySQL'],
            coverImage: 'images/screens/chalet-home.jpg',
            secondaryImages: [
                'images/screens/chalet-calendar.png',
                'images/screens/chalet-floors.png',
                'images/screens/chalet-account.png',
                'images/screens/chalet-admin.png',
            ],
            gallery: [
                [
                    'src' => 'images/screens/chalet-calendar.png',
                    'alt' => 'Calendrier de réservation et sélection des formules du chalet',
                    'caption' => 'Choix de la formule et calendrier des disponibilités en direct',
                ],
                [
                    'src' => 'images/screens/chalet-floors.png',
                    'alt' => 'Présentation des deux niveaux disponibles à la location',
                    'caption' => 'Détails des logements : rez-de-chaussée ou étage panoramique',
                ],
                [
                    'src' => 'images/screens/chalet-gallery.jpg',
                    'alt' => 'Galerie photo intégrée sur le site du chalet',
                    'caption' => 'Galerie photos du chalet et des espaces extérieurs',
                ],
                [
                    'src' => 'images/screens/chalet-account.png',
                    'alt' => 'Espace client avec suivi de réservation et paiement du solde',
                    'caption' => 'Espace client : suivi du séjour, acompte réglé et solde restant',
                ],
                [
                    'src' => 'images/screens/chalet-admin.png',
                    'alt' => 'Tableau de bord administrateur pour suivre les réservations',
                    'caption' => 'Espace administrateur : suivi des réservations, messages et galerie',
                ],
                [
                    'src' => 'images/screens/chalet-login.png',
                    'alt' => 'Page de connexion à l’espace membre du chalet',
                    'caption' => 'Écran de connexion vers l’espace client et propriétaire',
                ],
            ],
        );
    }

    private function buildGalleryProject(): Project
    {
        return new Project(
            slug: 'gallery-symfony',
            title: 'Art Gallery',
            contextLabel: 'Projet Symfony · 2025',
            featured: false,
            githubUrl: 'https://github.com/Simon-Van-Geel/gallery-symfony',
            summary: 'Galerie d’art en ligne développée sous Symfony. Filtrage des œuvres par catégorie et technique, fiches détaillées et système d’avis utilisateurs.',
            storyTitle: 'Mettre les œuvres au premier plan.',
            storyBody: 'Conçu avec Symfony, ce projet regroupe un carrousel d’exposition dès l’accueil, un catalogue paginé, des fiches détaillées avec dimensions et technique utilisée, ainsi qu’une page équipe et un espace d’administration pour publier de nouveaux tableaux et modérer les commentaires.',
            highlights: [
                'Accueil avec carrousel d’œuvres et mise en avant des collections',
                'Tri par catégories et techniques artistiques',
                'Fiche détaillée de chaque tableau avec espace commentaires',
                'Interface d’administration pour gérer les œuvres et les avis',
            ],
            tools: ['Symfony', 'Twig', 'PHP', 'MySQL'],
            coverImage: 'images/screens/gallery-collection.jpg',
            secondaryImages: [
                'images/screens/gallery-detail.jpg',
                'images/screens/gallery-about.jpg',
            ],
            gallery: [
                [
                    'src' => 'images/screens/gallery-detail.jpg',
                    'alt' => 'Fiche détaillée d’une œuvre exposée dans La Galerie',
                    'caption' => 'Fiche d’œuvre : description, technique, dimensions et avis visiteurs',
                ],
                [
                    'src' => 'images/screens/gallery-home.jpg',
                    'alt' => 'Page d’accueil de La Galerie avec carrousel d’œuvres',
                    'caption' => 'Accueil du site avec mise en avant des tableaux exposés',
                ],
                [
                    'src' => 'images/screens/gallery-about.jpg',
                    'alt' => 'Page À propos de La Galerie',
                    'caption' => 'Présentation de la galerie et chiffres clés',
                ],
            ],
        );
    }
}
