<?php

namespace App\Tests\Controller;

use App\Entity\Litter;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class LitterControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $manager;
    private EntityRepository $litterRepository;
    private string $path = '/litter/';

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->manager = static::getContainer()->get('doctrine')->getManager();
        $this->litterRepository = $this->manager->getRepository(Litter::class);

        foreach ($this->litterRepository->findAll() as $object) {
            $this->manager->remove($object);
        }

        $this->manager->flush();
    }

    public function testIndex(): void
    {
        $this->client->followRedirects();
        $crawler = $this->client->request('GET', $this->path);

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Litter index');

        // Use the $crawler to perform additional assertions e.g.
        // self::assertSame('Some text on the page', $crawler->filter('.p')->first()->text());
    }

    public function testNew(): void
    {
        $this->markTestIncomplete();
        $this->client->request('GET', sprintf('%snew', $this->path));

        self::assertResponseStatusCodeSame(200);

        $this->client->submitForm('Save', [
            'litter[date]' => 'Testing',
            'litter[wedding_id]' => 'Testing',
            'litter[dog_id]' => 'Testing',
        ]);

        self::assertResponseRedirects($this->path);

        self::assertSame(1, $this->litterRepository->count([]));
    }

    public function testShow(): void
    {
        $this->markTestIncomplete();
        $fixture = new Litter();
        $fixture->setDate('My Title');
        $fixture->setWedding_id('My Title');
        $fixture->setDog_id('My Title');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Litter');

        // Use assertions to check that the properties are properly displayed.
    }

    public function testEdit(): void
    {
        $this->markTestIncomplete();
        $fixture = new Litter();
        $fixture->setDate('Value');
        $fixture->setWedding_id('Value');
        $fixture->setDog_id('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s/edit', $this->path, $fixture->getId()));

        $this->client->submitForm('Update', [
            'litter[date]' => 'Something New',
            'litter[wedding_id]' => 'Something New',
            'litter[dog_id]' => 'Something New',
        ]);

        self::assertResponseRedirects('/litter/');

        $fixture = $this->litterRepository->findAll();

        self::assertSame('Something New', $fixture[0]->getDate());
        self::assertSame('Something New', $fixture[0]->getWedding_id());
        self::assertSame('Something New', $fixture[0]->getDog_id());
    }

    public function testRemove(): void
    {
        $this->markTestIncomplete();
        $fixture = new Litter();
        $fixture->setDate('Value');
        $fixture->setWedding_id('Value');
        $fixture->setDog_id('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));
        $this->client->submitForm('Delete');

        self::assertResponseRedirects('/litter/');
        self::assertSame(0, $this->litterRepository->count([]));
    }
}
