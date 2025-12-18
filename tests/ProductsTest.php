<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use Hautelook\AliceBundle\PhpUnit\RefreshDatabaseTrait;

class ProductsTest extends ApiTestCase
{
    use RefreshDatabaseTrait;
    protected static ?bool $alwaysBootKernel = true;
    
    public function testGetCollection(): void
    {
        $response = static::createClient()->request('GET', '/api/products');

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
    //     $response = static::createClient()->request('GET', '/api/products?page=2');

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
    //         'json' => [
    //             'mpn'          => '1234',
    //             'name'         => 'A Test Product',
    //             'description'  => 'A Test Description',
    //             'issueDate'    => '1985-07-31',
    //             'manufacturer' => '/api/manufacturers/1',
    //         ]
    //     ]);

    //     $this->assertResponseStatusCodeSame(201);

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