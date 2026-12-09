<?php

declare(strict_types=1);

namespace App\Model;

final readonly class Project
{
    /**
     * @param string[]                                                     $highlights
     * @param string[]                                                     $tools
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
        public string $coverImage,
        public array $secondaryImages,
        public array $gallery,
    ) {
    }
}
