<?php

declare(strict_types=1);

namespace App\Model;

final readonly class Project
{
    /**
     * @param string[]                                                     $highlights
     * @param string[]                                                     $tools
     * @param array<int, array{title: string, text: string}>               $decisions       Choix techniques expliqués
     * @param int                                                          $screenHeight    Hauteur des captures (largeur : 1440)
     * @param string[]                                                     $secondaryImages
     * @param array<int, array{src: string, alt: string, caption: string}> $gallery
     */
    public function __construct(
        public string $slug,
        public string $title,
        public string $contextLabel,
        public bool $featured,
        public string $githubUrl,
        public string $summary,
        public string $storyTitle,
        public string $storyBody,
        public array $highlights,
        public array $tools,
        public array $decisions,
        public int $screenHeight,
        public string $coverImage,
        public array $secondaryImages,
        public array $gallery,
    ) {
    }
}
