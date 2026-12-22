<?php

declare(strict_types=1);

namespace App\Tests\Command;

use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Filesystem\Filesystem;

final class ExportStaticCommandTest extends KernelTestCase
{
    public function testExportsAllPagesAndAssetsWithBasePath(): void
    {
        $kernel = self::bootKernel();
        $application = new Application($kernel);

        $tempOutput = sys_get_temp_dir() . '/portfolio_export_test_' . uniqid();
        $fs = new Filesystem();

        try {
            $command = $application->find('app:export-static');
            $tester = new CommandTester($command);
            $exitCode = $tester->execute([
                '--output' => $tempOutput,
                '--base-path' => '/portfolio',
            ]);

            self::assertSame(Command::SUCCESS, $exitCode);
            self::assertFileExists($tempOutput . '/.nojekyll');
            self::assertFileExists($tempOutput . '/index.html');
            self::assertFileExists($tempOutput . '/404.html');
            self::assertFileExists($tempOutput . '/tfe/index.html');
            self::assertFileExists($tempOutput . '/projets/chalet-location/index.html');
            self::assertFileExists($tempOutput . '/projets/gallery-symfony/index.html');
            self::assertFileExists($tempOutput . '/assets/manifest.json');
            self::assertFileExists($tempOutput . '/images/projects/chalet-home-1440.webp');
            self::assertFileExists($tempOutput . '/cv/cv-simon-van-geel.pdf');
            self::assertFileExists($tempOutput . '/robots.txt');
            self::assertStringContainsString('/projets/chalet-location/</loc>', (string) file_get_contents($tempOutput . '/sitemap.xml'));
            self::assertStringContainsString('Cette page n’existe pas', (string) file_get_contents($tempOutput . '/404.html'));

            $indexHtml = file_get_contents($tempOutput . '/index.html');
            self::assertIsString($indexHtml);
            self::assertStringContainsString('href="/portfolio/projets/chalet-location"', $indexHtml);
            self::assertStringContainsString('srcset="/portfolio/images/projects/chalet-home-720.webp 720w, /portfolio/images/projects/chalet-home-1440.webp 1440w"', $indexHtml);
            self::assertStringContainsString('"/portfolio/assets/', $indexHtml);
        } finally {
            $fs->remove($tempOutput);
        }
    }
}
