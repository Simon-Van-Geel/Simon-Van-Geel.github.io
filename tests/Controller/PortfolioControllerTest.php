<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

final class PortfolioControllerTest extends WebTestCase
{
    public function testHomePageRendersProfileSkillsAndProjects(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('.brand-mark', 'SVG.');
        self::assertSelectorTextContains('body', 'Développeur Web Full-Stack.');
        self::assertSelectorTextContains('body', 'Concevoir des applications web fiables, de A à Z.');
        self::assertSelectorTextContains('body', 'Langues');
        self::assertSelectorTextContains('body', 'Français (langue maternelle) · Anglais (professionnel)');
        self::assertSelectorTextContains('body', 'Chalet Gérardmer');
        self::assertSelectorTextContains('body', 'Art Gallery');
        self::assertSelectorTextNotContains('body', 'PC Express');
        self::assertSelectorTextContains('body', 'simvangeel@gmail.com');
        self::assertSelectorTextContains('body', 'Voir mon profil ↗');
        self::assertSelectorTextContains('body', 'Voir mes dépôts ↗');
        self::assertCount(0, $crawler->filter('form'));
        self::assertCount(2, $crawler->filter('.work-row'));
        self::assertCount(4, $crawler->filter('.skill-col'));
    }

    public function testTfeRouteRedirectsToChaletLocationPage(): void
    {
        $client = static::createClient();
        $client->request('GET', '/tfe');

        self::assertResponseRedirects('/projets/chalet-location');
    }

    public function testProjectShowPagesRenderAndUnknownReturnsNotFound(): void
    {
        $client = static::createClient();

        foreach (['chalet-location', 'gallery-symfony'] as $slug) {
            $client->request('GET', '/projets/' . $slug);
            self::assertResponseIsSuccessful();
        }

        $client->request('GET', '/projets/projet-web');
        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);

        $client->request('GET', '/projets/inexistant');
        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }
}
