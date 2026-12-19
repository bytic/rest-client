<?php

namespace ByTIC\RestClient\Tests\Client\Traits;

use ByTIC\RestClient\Client\BaseClient;
use ByTIC\RestClient\Client\Configuration\Configuration;
use ByTIC\RestClient\Normalizer\ResponseObjectNormalizer;
use ByTIC\RestClient\Tests\AbstractTest;
use Symfony\Component\Serializer\Serializer;

/**
 * Class HasSerializerTest
 * @package ByTIC\RestClient\Tests\Client\Traits
 */
class HasSerializerTest extends AbstractTest
{
    public function test_generateEncoders()
    {
        $config = Configuration::getDefaultConfiguration()
            ->addFormatSupport('json');

        $client = new BaseClient(null, $config);
        $serializer = $client->getSerializer();

        self::assertInstanceOf(Serializer::class, $serializer);
        self::assertTrue($serializer->supportsDecoding('json'));
    }

    public function test_responseObjectNormalizerSupportsOnlyJsonObjects()
    {
        $normalizer = new ResponseObjectNormalizer();

        self::assertTrue($normalizer->supportsDenormalization([], \stdClass::class, 'json'));
        self::assertFalse($normalizer->supportsDenormalization([], \stdClass::class, 'xml'));
        self::assertFalse($normalizer->supportsDenormalization([], \ArrayObject::class, 'json'));
        self::assertFalse($normalizer->supportsNormalization(new \stdClass(), 'json'));
    }

    public function test_deserializeJsonResponse()
    {
        $config = Configuration::getDefaultConfiguration()->addFormatSupport('json');
        $serializer = (new BaseClient(null, $config))->getSerializer();

        self::assertEquals((object) ['title' => 'example'], $serializer->deserialize('{"title":"example"}', \stdClass::class, 'json'));
    }
}