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
     *     role: string,
     *     intro: string,
     *     availability: string,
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
            'role' => 'Développeur web full-stack',
            'intro' => 'Je construis des applications web avec Symfony et Vue.js, de la base de données à l’interface. En 2026, j’ai développé l’annuaire du personnel de la Province de Namur pendant mon stage, et une plateforme de réservation avec paiement Stripe pour mon travail de fin d’études.',
            'availability' => 'Disponible pour un poste de développeur web à Namur, Philippeville et alentours, en hybride ou en télétravail.',
            'aboutTitle' => 'Concevoir des applications web fiables, de A à Z.',
            'aboutParagraphs' => [
                'Je suis diplômé de l’EAFC Namur-Cadets depuis 2026. J’interviens aussi bien sur l’architecture back-end que sur l’interface, avec une attention particulière à la clarté du code.',
                'À la Province de Namur comme pour mon travail de fin d’études, j’ai mené le projet en entier : conception, développement et documentation.',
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
                    'Français (langue maternelle)',
                    'Anglais (professionnel)',
                ],
            ],
        ];
    }

    /**
     * @return array<int, array{period: string, title: string, place: string, summary: string, points: string[]}>
     */
    public function getExperience(): array
    {
        return [
            [
                'period' => 'Avril à mai 2026',
                'title' => 'Stage de développeur web',
                'place' => 'Province de Namur',
                'summary' => 'Nouvel annuaire du personnel et organigramme de l’institution, en remplacement d’un système PHP obsolète.',
                'points' => [
                    'Application conçue et développée de zéro avec Symfony, puis intégrée à l’intranet SharePoint',
                    'API interne modifiée avec l’équipe technique pour réduire les temps de chargement',
                    'Documentation technique rédigée et projet transmis à l’équipe interne en fin de mission',
                ],
            ],
            [
                'period' => '2024 à 2026',
                'title' => 'Formation Webdeveloper',
                'place' => 'EAFC Namur-Cadets',
                'summary' => 'Enseignement supérieur de type court (promotion sociale), conclu par la plateforme de réservation Chalet Gérardmer.',
                'points' => [],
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
            contextLabel: 'Travail de fin d’études, 2026',
            featured: true,
            githubUrl: 'https://github.com/Simon-Van-Geel/chalet-location',
            summary: 'Plateforme de réservation pour un chalet modulable dans les Vosges. On réserve un étage ou le chalet complet, on paie l’acompte puis le solde avec Stripe, et le propriétaire gère tout depuis son tableau de bord.',
            storyTitle: 'Louer un étage ou tout le chalet.',
            storyBody: 'Pour mon travail de fin d’études à l’EAFC Namur-Cadets, j’ai imaginé une plateforme complète pour un chalet situé à Gérardmer. Le visiteur découvre les espaces en photos, consulte les activités de la région, vérifie les disponibilités en direct et réserve son séjour en versant un acompte, tandis que le propriétaire gère le planning et les tarifs depuis son espace dédié.',
            highlights: [
                'Réservation au choix : rez-de-chaussée, 1er étage ou chalet complet',
                'Calendrier des disponibilités et calcul automatique selon les saisons',
                'Paiement en ligne sécurisé (acompte puis solde) et confirmation par e-mail',
                'Galerie photo du chalet, avis clients et activités dans les Vosges',
            ],
            tools: ['Symfony', 'Vue.js', 'Stripe', 'MySQL'],
            decisions: [
                [
                    'title' => 'Le prix se calcule sur le serveur',
                    'text' => 'À la réservation, Symfony recalcule chaque nuit selon la saison, ajoute les services et en déduit l’acompte de 30 %. Le montant affiché dans le navigateur n’est jamais repris tel quel.',
                ],
                [
                    'title' => 'Une réservation n’existe qu’une fois payée',
                    'text' => 'Elle est créée à la réception du webhook Stripe, après vérification de sa signature. Un paiement abandonné ne bloque donc aucune date du calendrier.',
                ],
                [
                    'title' => 'Deux clients ne peuvent pas obtenir les mêmes dates',
                    'text' => 'Quand le paiement arrive, Symfony verrouille les étages concernés et revérifie les dates dans une transaction. Si un autre client a payé entre-temps, le second est remboursé automatiquement et prévenu par e-mail.',
                ],
                [
                    'title' => 'Le contrat part avec la confirmation',
                    'text' => 'Dès que l’acompte est réglé, l’application génère le contrat en PDF et l’envoie au client en pièce jointe.',
                ],
                [
                    'title' => 'Un solde impayé libère le séjour',
                    'text' => 'Une commande Symfony annule les réservations dont le solde n’est pas réglé sept jours avant l’arrivée.',
                ],
            ],
            screenHeight: 790,
            coverImage: 'chalet-home',
            secondaryImages: ['chalet-calendar', 'chalet-admin'],
            gallery: [
                [
                    'src' => 'chalet-calendar',
                    'alt' => 'Choix entre rez-de-chaussée, étage et chalet complet, au-dessus du calendrier',
                    'caption' => 'Choix de la formule et des dates de séjour',
                ],
                [
                    'src' => 'chalet-account',
                    'alt' => 'Espace client avec l’acompte réglé et le solde restant à payer',
                    'caption' => 'Espace client : suivi du séjour et paiement du solde',
                ],
                [
                    'src' => 'chalet-floors',
                    'alt' => 'Présentation des deux niveaux du chalet avec leur prix par nuit',
                    'caption' => 'Les deux logements : rez-de-chaussée et étage panoramique',
                ],
                [
                    'src' => 'chalet-admin',
                    'alt' => 'Tableau de bord du propriétaire avec la liste filtrable des réservations',
                    'caption' => 'Tableau de bord : réservations, messages, saisons, tarifs et avis',
                ],
            ],
        );
    }

    private function buildGalleryProject(): Project
    {
        return new Project(
            slug: 'gallery-symfony',
            title: 'Art Gallery',
            contextLabel: 'Projet de formation, 2025',
            featured: false,
            githubUrl: 'https://github.com/Simon-Van-Geel/gallery-symfony',
            summary: 'Galerie d’art en ligne développée avec Symfony : catalogue paginé, fiches d’œuvres détaillées, commentaires des visiteurs et espace d’administration.',
            storyTitle: 'Mettre les œuvres au premier plan.',
            storyBody: 'Réalisé avec Symfony pendant ma formation, ce projet regroupe un carrousel d’exposition dès l’accueil, un catalogue paginé, des fiches détaillées avec dimensions et technique utilisée, ainsi qu’une page équipe et un espace d’administration pour publier de nouveaux tableaux et modérer les commentaires.',
            highlights: [
                'Accueil avec carrousel d’œuvres et mise en avant des collections',
                'Catalogue paginé, avec la catégorie et la technique de chaque œuvre',
                'Fiche détaillée de chaque tableau avec espace commentaires',
                'Administration pour gérer les œuvres et modérer les commentaires',
            ],
            tools: ['Symfony', 'Twig', 'PHP', 'MySQL'],
            decisions: [
                [
                    'title' => 'Six œuvres par page',
                    'text' => 'Le catalogue ne montre que les tableaux publiés, du plus récent au plus ancien, et se parcourt page par page.',
                ],
                [
                    'title' => 'Des commentaires sous contrôle',
                    'text' => 'Seuls les visiteurs connectés peuvent commenter une œuvre, et l’administrateur peut masquer ou republier chaque message.',
                ],
                [
                    'title' => 'Une connexion protégée',
                    'text' => 'Trois tentatives de connexion par quart d’heure : le limiteur de Symfony freine les essais de mots de passe en série.',
                ],
            ],
            screenHeight: 900,
            coverImage: 'gallery-collection',
            secondaryImages: [
                'gallery-detail',
                'gallery-home',
            ],
            gallery: [
                [
                    'src' => 'gallery-detail',
                    'alt' => 'Fiche détaillée d’une œuvre exposée dans La Galerie',
                    'caption' => 'Fiche d’œuvre : description, technique, dimensions et avis visiteurs',
                ],
                [
                    'src' => 'gallery-home',
                    'alt' => 'Page d’accueil de La Galerie avec carrousel d’œuvres',
                    'caption' => 'Accueil du site avec mise en avant des tableaux exposés',
                ],
                [
                    'src' => 'gallery-about',
                    'alt' => 'Page À propos de La Galerie',
                    'caption' => 'Présentation de la galerie et chiffres clés',
                ],
            ],
        );
    }
}
