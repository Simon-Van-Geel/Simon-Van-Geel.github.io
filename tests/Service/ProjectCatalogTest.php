<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Service\ProjectCatalog;
use PHPUnit\Framework\TestCase;

final class ProjectCatalogTest extends TestCase
{
    private ProjectCatalog $catalog;

    protected function setUp(): void
    {
        $this->catalog = new ProjectCatalog();
    }

    public function testCatalogContainsTwoProjectsWithTfeFeatured(): void
    {
        $projects = $this->catalog->getAll();
        self::assertCount(2, $projects);

        $featured = $this->catalog->getFeatured();
        self::assertSame('chalet-location', $featured->slug);
        self::assertTrue($featured->featured);
        self::assertSame('https://github.com/Simon-Van-Geel/chalet-location', $featured->githubUrl);
        self::assertCount(4, $featured->gallery);
    }

    public function testFindBySlugAndNext(): void
    {
        self::assertNotNull($this->catalog->findBySlug('chalet-location'));
        self::assertNotNull($this->catalog->findBySlug('gallery-symfony'));
        self::assertNull($this->catalog->findBySlug('projet-web'));
        self::assertNull($this->catalog->findBySlug('unknown-repo'));

        self::assertSame('gallery-symfony', $this->catalog->findNext('chalet-location')->slug);
        self::assertSame('chalet-location', $this->catalog->findNext('gallery-symfony')->slug);
    }

    public function testEveryScreenExistsInBothSizesWithTheDeclaredRatio(): void
    {
        $dir = dirname(__DIR__, 2) . '/public/images/projects/';

        foreach ($this->catalog->getAll() as $project) {
            $names = [$project->coverImage, ...$project->secondaryImages, ...array_column($project->gallery, 'src')];

            foreach ($names as $name) {
                self::assertFileExists($dir . $name . '-720.webp');
                self::assertFileExists($dir . $name . '-1440.webp');

                $size = getimagesize($dir . $name . '-1440.webp');
                self::assertIsArray($size);
                self::assertSame([1440, $project->screenHeight], [$size[0], $size[1]]);
            }
        }
    }

    public function testInternshipAndEducationArePresented(): void
    {
        $places = array_column($this->catalog->getExperience(), 'place');

        self::assertSame(['Province de Namur', 'EAFC Namur-Cadets'], $places);
    }
}
