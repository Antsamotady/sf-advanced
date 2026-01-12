<?php

namespace App\Tests;

use App\Entity\User;
use App\Entity\ApiToken;
use Doctrine\ORM\EntityManagerInterface;
use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Hautelook\AliceBundle\PhpUnit\RefreshDatabaseTrait;

class ProductsTest extends ApiTestCase
{
    // use RefreshDatabaseTrait;
    protected static ?bool $alwaysBootKernel = true;

    private const API_TOKEN = '041442911707727092793249090329455500013158256271';
    private HttpClientInterface $httpClient;
    private EntityManagerInterface $entityManager;

    protected function setUp(): void
    {
        $this->httpClient = static::createClient();
        $this->entityManager = static::getContainer()->get(EntityManagerInterface::class);

        $user = new User();
        $user->setEmail('test@example.com');
        $user->setPassword('password');
        $this->entityManager->persist($user);
        $this->entityManager->flush();

        $apiToken = new ApiToken();
        $apiToken->setToken(self::API_TOKEN);
        $apiToken->setOwner($user);
        $this->entityManager->persist($apiToken);
        $this->entityManager->flush();
    }

    public function testGetCollection(): void
    {
        $response = $this->httpClient->request('GET', '/api/products', [
            'headers' => [
                'x-api-token' => self::API_TOKEN,
            ],
        ]);

        $this->assertResponseIsSuccessful();

        $this->assertResponseHeaderSame(
            'content-type', 'application/ld+json; charset=utf-8'
        );

        /*
        * The test failure is due to API Platform 4.x changing the default response format for collections. 
        * The JSON-LD context now uses plain keys like 
        * @type: 'Collection' and totalItems instead of hydra:Collection and hydra:totalItems.
        */
        $this->assertJsonContains([
            '@context'         => '/api/contexts/Product',
            '@id'              => '/api/products',
            '@type'            => 'Collection',
            'totalItems' => 100,
            'view'       => [
                '@id'         => '/api/products?page=1',
                '@type'       => 'PartialCollectionView',
                'first' => '/api/products?page=1',
                'last'  => '/api/products?page=20',
                'next'  => '/api/products?page=2',
            ],
        ]);

        $this->assertCount(5, $response->toArray()['member']);
    }

    // public function testPagination(): void
    // {
    //     static::createClient()->request('GET', '/api/products?page=2');

    //     $this->assertJsonContains([
    //         'view'       => [
    //             '@id'            => '/api/products?page=2',
    //             '@type'          => 'PartialCollectionView',
    //             'first'    => '/api/products?page=1',
    //             'last'     => '/api/products?page=20',
    //             'previous' => '/api/products?page=1',
    //             'next'     => '/api/products?page=3',
    //         ],
    //     ]);
    // }

    // public function testCreateProduct(): void
    // {
    //     static::createClient()->request('POST', '/api/products', [
    //         'headers' => [
    //             'Content-Type' => 'application/ld+json',
    //         ],
    //         'json' => [
    //             'mpn'          => '1234',
    //             'name'         => 'A Test Product',
    //             'description'  => 'A Test Description',
    //             'issueDate'    => '1985-07-31',
    //             'manufacturer' => '/api/manufacturers/133',
    //         ]
    //     ]);

    //      $this->assertResponseStatusCodeSame(201);

    //     $this->assertResponseHeaderSame(
    //         'content-type', 'application/ld+json; charset=utf-8'
    //     );

    //     $this->assertJsonContains([
    //         'mpn'          => '1234',
    //         'name'         => 'A Test Product',
    //         'description'  => 'A Test Description',
    //         'issueDate'    => '1985-07-31T00:00:00+00:00'
    //     ]);
    // }

    // public function testUpdateProduct(): void
    // {
    //     $client = static::createClient();

    //     $client->request('PUT', '/api/products/1', ['json' => [
    //         'description' => 'An updated description',
    //     ]]);

    //     $this->assertResponseIsSuccessful();
    //     $this->assertJsonContains([
    //         '@id'         => '/api/products/1',
    //         'description' => 'An updated description',
    //     ]);
    // }

    // public function testCreateInvalidProduct(): void
    // {
    //     static::createClient()->request('POST', '/api/products', ['json' => [
    //         'mpn'          => '1234',
    //         'name'         => 'A Test Product',
    //         'description'  => 'A Test Description',
    //         'issueDate'    => '1985-07-31',
    //         'manufacturer' => null,
    //     ]]);

    //     $this->assertResponseStatusCodeSame(422);
    //     $this->assertResponseHeaderSame('content-type', 'application/ld+json; charset=utf-8');

    //     $this->assertJsonContains([
    //         '@context'          => '/api/contexts/ConstraintViolationList',
    //         '@type'             => 'ConstraintViolationList',
    //         'title'       => 'An error occurred',
    //         'description' => 'manufacturer: This value should not be null.',
    //     ]);
    // }
}
