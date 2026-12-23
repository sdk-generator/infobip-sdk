<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cCreateFactApiRequest,
    N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cDeleteFactsApiRequest,
    N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cFactApiResponse,
    N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cFactPageApiResponse,
    N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cUpdateFactApiRequest
};
use \InfobipSDK\Query\GetFactsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Context1FactsApi extends InfobipSDK
{
    public static function delete(
        N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cDeleteFactsApiRequest $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/context/1/facts',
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
            responses: [204 => null, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }

    public static function get(
        ?GetFactsQuery $query = null,
        ?Connector $connector = null,
    ): N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cFactPageApiResponse {
        /** @var N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cFactPageApiResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/context/1/facts',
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
            responses: [200 => N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cFactPageApiResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cCreateFactApiRequest $body,
        ?Connector $connector = null,
    ): N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cFactApiResponse {
        /** @var N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cFactApiResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/context/1/facts',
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
            responses: [201 => N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cFactApiResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 409 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Connector $connector = null,
    ): N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cFactApiResponse {
        /** @var N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cFactApiResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/context/1/facts/{id}',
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
            responses: [200 => N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cFactApiResponse::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putById(
        string $id,
        N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cUpdateFactApiRequest $body,
        ?Connector $connector = null,
    ): N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cFactApiResponse {
        /** @var N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cFactApiResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/context/1/facts/{id}',
            path: new UriParams(['id' => $id]),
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
            responses: [200 => N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cFactApiResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
