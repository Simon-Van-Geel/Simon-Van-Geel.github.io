<?php

declare(strict_types=1);

namespace App\Command;

use App\Service\ProjectCatalog;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\HttpKernelInterface;
use Twig\Environment;

#[AsCommand(
    name: 'app:export-static',
    description: 'Exporte le portfolio en site statique (HTML, CSS, JS, images) pour GitHub Pages.',
)]
final class ExportStaticCommand extends Command
{
    public function __construct(
        private readonly HttpKernelInterface $kernel,
        private readonly ProjectCatalog $catalog,
        private readonly Environment $twig,
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
        #[Autowire('%app.site_url%')]
        private readonly string $siteUrl,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('output', null, InputOption::VALUE_REQUIRED, 'Répertoire de sortie', 'dist')
            ->addOption('base-path', null, InputOption::VALUE_REQUIRED, 'Préfixe d’URL (ex: /portfolio)', '');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $fs = new Filesystem();

        $outputOption = (string) $input->getOption('output');
        $targetDir = $this->resolveOutputDir($outputOption);
        $basePath = $this->normalizeBasePath((string) $input->getOption('base-path'));

        $publicDir = $this->projectDir . '/public';
        if (!$fs->exists($publicDir . '/assets/manifest.json')) {
            $io->error('Les assets ne sont pas compilés. Exécutez d’abord "php bin/console asset-map:compile".');

            return Command::FAILURE;
        }

        $fs->remove($targetDir);
        $fs->mkdir($targetDir);

        $routes = ['/' => 'index.html'];
        foreach ($this->catalog->getAll() as $project) {
            $routes['/projets/' . $project->slug] = 'projets/' . $project->slug . '/index.html';
        }

        foreach ($routes as $uri => $relativeTarget) {
            $response = $this->kernel->handle(Request::create($uri, 'GET'));
            if ($response->getStatusCode() !== 200) {
                $io->error(sprintf('La route %s a retourné le code %d.', $uri, $response->getStatusCode()));

                return Command::FAILURE;
            }

            $html = $this->rewriteBasePath((string) $response->getContent(), $basePath);
            $fs->dumpFile($targetDir . '/' . $relativeTarget, $html);
        }

        // Fallback pages and static hosting helpers
        $tfeUrl = $basePath . '/projets/chalet-location/';
        $fs->dumpFile($targetDir . '/tfe/index.html', $this->buildRedirectHtml($tfeUrl));
        $notFoundHtml = $this->twig->render('@Twig/Exception/error404.html.twig');
        $fs->dumpFile($targetDir . '/404.html', $this->rewriteBasePath($notFoundHtml, $basePath));
        $fs->dumpFile($targetDir . '/sitemap.xml', $this->buildSitemap(array_keys($routes)));
        $fs->dumpFile($targetDir . '/robots.txt', sprintf("User-agent: *\nAllow: /\n\nSitemap: %s/sitemap.xml\n", $this->siteUrl));
        $fs->dumpFile($targetDir . '/.nojekyll', '');

        $fs->mirror($publicDir . '/assets', $targetDir . '/assets');
        $fs->mirror($publicDir . '/images', $targetDir . '/images');
        $fs->mirror($publicDir . '/cv', $targetDir . '/cv');

        $io->success(sprintf('Export statique terminé dans "%s" (%d pages générées).', $targetDir, count($routes)));

        return Command::SUCCESS;
    }

    private function resolveOutputDir(string $outputOption): string
    {
        if (str_starts_with($outputOption, '/') || preg_match('#^[A-Za-z]:[\\\\/]#', $outputOption) === 1) {
            return rtrim($outputOption, '\\/');
        }

        return $this->projectDir . '/' . trim($outputOption, '\\/');
    }

    private function normalizeBasePath(string $basePath): string
    {
        $trimmed = trim($basePath, "/ \t\n\r\0\x0B");

        return $trimmed === '' ? '' : '/' . $trimmed;
    }

    private function rewriteBasePath(string $html, string $basePath): string
    {
        if ($basePath === '') {
            return $html;
        }

        // Prefix root-relative HTML attributes (excluding protocol-relative // links)
        $html = (string) preg_replace(
            '/\b(href|src|data-lightbox-src-param)="\/(?!\/)/',
            '$1="' . $basePath . '/',
            $html,
        );

        // Prefix every candidate of srcset attributes ("/a.webp 720w, /b.webp 1440w")
        $html = (string) preg_replace_callback(
            '/\bsrcset="([^"]+)"/',
            static fn (array $m): string => 'srcset="' . preg_replace('#(^|,\s*)/(?!/)#', '$1' . $basePath . '/', $m[1]) . '"',
            $html,
        );

        // Prefix AssetMapper importmap JSON entries ("/assets/..." and "\/assets\/...")
        $html = str_replace('"/assets/', '"' . $basePath . '/assets/', $html);
        $escapedPrefix = str_replace('/', '\\/', $basePath);

        return str_replace('"\/assets\/', '"' . $escapedPrefix . '\/assets\/', $html);
    }

    /**
     * @param string[] $uris
     */
    private function buildSitemap(array $uris): string
    {
        $entries = array_map(
            fn (string $uri): string => sprintf('  <url><loc>%s%s/</loc></url>', $this->siteUrl, rtrim($uri, '/')),
            $uris,
        );

        return "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
            . "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n"
            . implode("\n", $entries)
            . "\n</urlset>\n";
    }

    private function buildRedirectHtml(string $targetUrl): string
    {
        $escaped = htmlspecialchars($targetUrl, ENT_QUOTES, 'UTF-8');

        return <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="0; url={$escaped}">
    <title>Redirection…</title>
</head>
<body>
    <p>Redirection vers <a href="{$escaped}">Chalet Gérardmer (TFE)</a>…</p>
</body>
</html>
HTML;
    }
}
