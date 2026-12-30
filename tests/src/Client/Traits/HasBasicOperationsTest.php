<?php

namespace ByTIC\RestClient\Tests\Client\Traits;

use ByTIC\RestClient\Client\BaseClient;
use ByTIC\RestClient\Client\Configuration\Configuration;
use ByTIC\RestClient\Tests\AbstractTest;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use Http\Factory\Guzzle\StreamFactory;
use Http\Mock\Client;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;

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

    public function test_post_uses_injected_psr17_factories()
    {
        $config = Configuration::getDefaultConfiguration()
            ->setHost('example.com')
            ->addFormatSupport('json');
        $httpClient = new Client();
        $httpClient->addResponse(new Response(200, ['Content-Type' => 'application/json'], '{}'));
        $client = new BaseClient($httpClient, $config);

        $requestFactory = $this->createMock(RequestFactoryInterface::class);
        $requestFactory->expects(self::once())
            ->method('createRequest')
            ->with('POST', self::callback(function ($uri) {
                return (string) $uri === '/todos';
            }))
            ->willReturn(new Request('POST', '/todos'));
        $streamFactory = $this->createMock(StreamFactoryInterface::class);
        $streamFactory->expects(self::once())
            ->method('createStream')
            ->with('title=example')
            ->willReturn((new StreamFactory())->createStream('title=example'));
        $client->setRequestFactory($requestFactory);
        $client->setStreamFactory($streamFactory);

        $client->post('/todos', ['title' => 'example']);
        self::assertSame('title=example', (string) $httpClient->getLastRequest()->getBody());
    }
}