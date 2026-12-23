<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\D32f709b8e696d073f5212b1e1d90721a8fd1118bf2c8abce078bf2baf7d1707SubdomainPage;
use \InfobipSDK\DTO\{
    ApiException, E7089e7463ca9bbf5ccd1fc35b7db93dfead631972de2930bb5def17a2b45bf6ApiException,
    Febbeec59369f28c0a6e3ddd1a2666aea9869953e0893914d340d35c6901410cSubdomain,
    Febbeec59369f28c0a6e3ddd1a2666aea9869953e0893914d340d35c6901410cSubdomainRequest
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CallLink1SubdomainsApi extends InfobipSDK
{
    public static function get(
        ?Connector $connector = null,
    ): D32f709b8e696d073f5212b1e1d90721a8fd1118bf2c8abce078bf2baf7d1707SubdomainPage {
        /** @var D32f709b8e696d073f5212b1e1d90721a8fd1118bf2c8abce078bf2baf7d1707SubdomainPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/call-link/1/subdomains',
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [200 => D32f709b8e696d073f5212b1e1d90721a8fd1118bf2c8abce078bf2baf7d1707SubdomainPage::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E7089e7463ca9bbf5ccd1fc35b7db93dfead631972de2930bb5def17a2b45bf6ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        Febbeec59369f28c0a6e3ddd1a2666aea9869953e0893914d340d35c6901410cSubdomainRequest $body,
        ?Connector $connector = null,
    ): Febbeec59369f28c0a6e3ddd1a2666aea9869953e0893914d340d35c6901410cSubdomain {
        /** @var Febbeec59369f28c0a6e3ddd1a2666aea9869953e0893914d340d35c6901410cSubdomain $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/call-link/1/subdomains',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [200 => Febbeec59369f28c0a6e3ddd1a2666aea9869953e0893914d340d35c6901410cSubdomain::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E7089e7463ca9bbf5ccd1fc35b7db93dfead631972de2930bb5def17a2b45bf6ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteById(
        string $id,
        ?Connector $connector = null,
    ): Febbeec59369f28c0a6e3ddd1a2666aea9869953e0893914d340d35c6901410cSubdomain {
        /** @var Febbeec59369f28c0a6e3ddd1a2666aea9869953e0893914d340d35c6901410cSubdomain $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/call-link/1/subdomains/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [200 => Febbeec59369f28c0a6e3ddd1a2666aea9869953e0893914d340d35c6901410cSubdomain::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E7089e7463ca9bbf5ccd1fc35b7db93dfead631972de2930bb5def17a2b45bf6ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
