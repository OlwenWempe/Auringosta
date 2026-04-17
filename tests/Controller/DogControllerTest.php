<?php

namespace App\Tests\Controller;

use App\Entity\Dog;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class DogControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $manager;
    private EntityRepository $dogRepository;
    private string $path = '/dog/';

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->manager = static::getContainer()->get('doctrine')->getManager();
        $this->dogRepository = $this->manager->getRepository(Dog::class);

        foreach ($this->dogRepository->findAll() as $object) {
            $this->manager->remove($object);
        }

        $this->manager->flush();
    }

    public function testIndex(): void
    {
        $this->client->followRedirects();
        $crawler = $this->client->request('GET', $this->path);

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Dog index');

        // Use the $crawler to perform additional assertions e.g.
        // self::assertSame('Some text on the page', $crawler->filter('.p')->first()->text());
    }

    public function testNew(): void
    {
        $this->markTestIncomplete();
        $this->client->request('GET', sprintf('%snew', $this->path));

        self::assertResponseStatusCodeSame(200);

        $this->client->submitForm('Save', [
            'dog[name]' => 'Testing',
            'dog[gender]' => 'Testing',
            'dog[description]' => 'Testing',
            'dog[for_sale]' => 'Testing',
            'dog[status]' => 'Testing',
            'dog[price]' => 'Testing',
            'dog[allowed_to_display]' => 'Testing',
            'dog[father_id]' => 'Testing',
            'dog[father]' => 'Testing',
            'dog[mother_id]' => 'Testing',
            'dog[mother]' => 'Testing',
            'dog[wedding]' => 'Testing',
            'dog[female_wedding]' => 'Testing',
            'dog[DogClass]' => 'Testing',
        ]);

        self::assertResponseRedirects($this->path);

        self::assertSame(1, $this->dogRepository->count([]));
    }

    public function testShow(): void
    {
        $this->markTestIncomplete();
        $fixture = new Dog();
        $fixture->setName('My Title');
        $fixture->setGender('My Title');
        $fixture->setDescription('My Title');
        $fixture->setFor_sale('My Title');
        $fixture->setStatus('My Title');
        $fixture->setPrice('My Title');
        $fixture->setAllowed_to_display('My Title');
        $fixture->setFather_id('My Title');
        $fixture->setFather('My Title');
        $fixture->setMother_id('My Title');
        $fixture->setMother('My Title');
        $fixture->setWedding('My Title');
        $fixture->setFemale_wedding('My Title');
        $fixture->setDogClass('My Title');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Dog');

        // Use assertions to check that the properties are properly displayed.
    }

    public function testEdit(): void
    {
        $this->markTestIncomplete();
        $fixture = new Dog();
        $fixture->setName('Value');
        $fixture->setGender('Value');
        $fixture->setDescription('Value');
        $fixture->setFor_sale('Value');
        $fixture->setStatus('Value');
        $fixture->setPrice('Value');
        $fixture->setAllowed_to_display('Value');
        $fixture->setFather_id('Value');
        $fixture->setFather('Value');
        $fixture->setMother_id('Value');
        $fixture->setMother('Value');
        $fixture->setWedding('Value');
        $fixture->setFemale_wedding('Value');
        $fixture->setDogClass('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s/edit', $this->path, $fixture->getId()));

        $this->client->submitForm('Update', [
            'dog[name]' => 'Something New',
            'dog[gender]' => 'Something New',
            'dog[description]' => 'Something New',
            'dog[for_sale]' => 'Something New',
            'dog[status]' => 'Something New',
            'dog[price]' => 'Something New',
            'dog[allowed_to_display]' => 'Something New',
            'dog[father_id]' => 'Something New',
            'dog[father]' => 'Something New',
            'dog[mother_id]' => 'Something New',
            'dog[mother]' => 'Something New',
            'dog[wedding]' => 'Something New',
            'dog[female_wedding]' => 'Something New',
            'dog[DogClass]' => 'Something New',
        ]);

        self::assertResponseRedirects('/dog/');

        $fixture = $this->dogRepository->findAll();

        self::assertSame('Something New', $fixture[0]->getName());
        self::assertSame('Something New', $fixture[0]->getGender());
        self::assertSame('Something New', $fixture[0]->getDescription());
        self::assertSame('Something New', $fixture[0]->getFor_sale());
        self::assertSame('Something New', $fixture[0]->getStatus());
        self::assertSame('Something New', $fixture[0]->getPrice());
        self::assertSame('Something New', $fixture[0]->getAllowed_to_display());
        self::assertSame('Something New', $fixture[0]->getFather_id());
        self::assertSame('Something New', $fixture[0]->getFather());
        self::assertSame('Something New', $fixture[0]->getMother_id());
        self::assertSame('Something New', $fixture[0]->getMother());
        self::assertSame('Something New', $fixture[0]->getWedding());
        self::assertSame('Something New', $fixture[0]->getFemale_wedding());
        self::assertSame('Something New', $fixture[0]->getDogClass());
    }

    public function testRemove(): void
    {
        $this->markTestIncomplete();
        $fixture = new Dog();
        $fixture->setName('Value');
        $fixture->setGender('Value');
        $fixture->setDescription('Value');
        $fixture->setFor_sale('Value');
        $fixture->setStatus('Value');
        $fixture->setPrice('Value');
        $fixture->setAllowed_to_display('Value');
        $fixture->setFather_id('Value');
        $fixture->setFather('Value');
        $fixture->setMother_id('Value');
        $fixture->setMother('Value');
        $fixture->setWedding('Value');
        $fixture->setFemale_wedding('Value');
        $fixture->setDogClass('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));
        $this->client->submitForm('Delete');

        self::assertResponseRedirects('/dog/');
        self::assertSame(0, $this->dogRepository->count([]));
    }
}
