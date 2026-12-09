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
        self::assertCount(6, $featured->gallery);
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

    public function testAllReferencedAssetsExistInPublicDirectory(): void
    {
        $publicDir = dirname(__DIR__, 2) . '/public/';

        foreach ($this->catalog->getAll() as $project) {
            self::assertFileExists($publicDir . $project->coverImage);

            foreach ($project->secondaryImages as $secondary) {
                self::assertFileExists($publicDir . $secondary);
            }

            foreach ($project->gallery as $item) {
                self::assertFileExists($publicDir . $item['src']);
            }
        }
    }
}
