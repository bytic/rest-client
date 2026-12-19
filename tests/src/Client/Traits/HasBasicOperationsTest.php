<?php

namespace ByTIC\RestClient\Tests\Client\Traits;

use ByTIC\RestClient\Client\BaseClient;
use ByTIC\RestClient\Client\Configuration\Configuration;
use ByTIC\RestClient\Tests\AbstractTest;
use GuzzleHttp\Psr7\Response;
use Http\Mock\Client;

/**
 * Class HasBasicOperationsTest
 * @package ByTIC\RestClient\Tests\Client\Traits
 */
class HasBasicOperationsTest extends AbstractTest
{
    public function test_get()
    {
        $config = Configuration::getDefaultConfiguration()
            ->setHost('jsonplaceholder.typicode.com')
            ->addFormatSupport('json');

        $httpClient = new Client();
        $httpClient->addResponse(new Response(200, ['Content-Type' => 'application/json'], '{"title":"delectus aut autem"}'));
        $client = new BaseClient($httpClient, $config);
        $response = $client->get('/todos/1');
        self::assertInstanceOf(\stdClass::class, $response);
        self::assertSame('delectus aut autem', $response->title);
    }
}