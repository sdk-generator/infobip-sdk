<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, UpsertRequestDocsSchema};
use \InfobipSDK\DTOs\People\Resource3\Persons\Upsert\Patch\Response207;
use \InfobipSDK\DTOs\People\Resource3\Persons\Upsert\Put\Response207 as Response2072;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class People3PersonsUpsertApi extends InfobipSDK
{
    public static function patch(
        UpsertRequestDocsSchema $body,
        ?Connector $connector = null,
    ): Response207 {
        /** @var Response207 $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/people/3/persons/upsert',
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
            responses: [207 => Response207::class, 400 => 'mixed', 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        UpsertRequestDocsSchema $body,
        ?Connector $connector = null,
    ): Response2072 {
        /** @var Response2072 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/people/3/persons/upsert',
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
            responses: [207 => Response2072::class, 400 => 'mixed', 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
