<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, Fc7dd544c10bf8ba502ba371088d1382022decf6a1acc2d0fa20f0b7f272047dApiException,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberResponse,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumbersResponse,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553PurchaseNumberRequest,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553UpdateOwnedNumberRequest
};
use \InfobipSDK\Query\ListOwnedNumbersQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Numbers1NumbersApi extends InfobipSDK
{
    public static function get(
        ?ListOwnedNumbersQuery $query = null,
        ?Connector $connector = null,
    ): N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumbersResponse {
        /** @var N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumbersResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/numbers/1/numbers',
            query: $query,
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
            responses: [200 => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumbersResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553PurchaseNumberRequest $body,
        ?Connector $connector = null,
    ): N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberResponse|null {
        /** @var N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/numbers/1/numbers',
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
            responses: [200 => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberResponse::class, 201 => null, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => Fc7dd544c10bf8ba502ba371088d1382022decf6a1acc2d0fa20f0b7f272047dApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByNumberKey(
        string $numberKey,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/numbers/1/numbers/{numberKey}',
            path: new UriParams(['numberKey' => $numberKey]),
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
            responses: [204 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function getByNumberKey(
        string $numberKey,
        ?Connector $connector = null,
    ): N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberResponse {
        /** @var N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/numbers/1/numbers/{numberKey}',
            path: new UriParams(['numberKey' => $numberKey]),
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
            responses: [200 => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByNumberKey(
        string $numberKey,
        N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553UpdateOwnedNumberRequest $body,
        ?Connector $connector = null,
    ): N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberResponse {
        /** @var N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/numbers/1/numbers/{numberKey}',
            path: new UriParams(['numberKey' => $numberKey]),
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
            responses: [200 => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberResponse::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => Fc7dd544c10bf8ba502ba371088d1382022decf6a1acc2d0fa20f0b7f272047dApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
