<?php
declare(strict_types=1);

namespace InfobipSDK\Api\People\Resource3;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\People\Resource3\Lists\ByListName\{Patch as ByListNamePatch, Put as ByListNamePut};
use \InfobipSDK\DTOs\ApiException;
use \InfobipSDK\Path\People\Resource3\Lists\ByListName;
use \InfobipSDK\Query\People\Resource3\Lists\{Delete, Get};
use \InfobipSDK\Query\People\Resource3\Lists\ByListName\{Patch, Put};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ListsApi extends InfobipSDK
{
    public static function delete(
        Delete $query,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/people/3/lists',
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
            responses: [204 => null, 400 => 'mixed', 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => 'mixed', 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): mixed {
        return self::call(
            method: Methods::GET,
            uri: '/people/3/lists',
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
            responses: [200 => 'mixed', 400 => 'mixed', 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => 'mixed', 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function patchByListName(
        ByListName $path,
        Patch $query,
        ByListNamePatch $body,
        ?Connector $connector = null,
    ): mixed {
        return self::call(
            method: Methods::PATCH,
            uri: '/people/3/lists/{listName}',
            path: $path,
            query: $query,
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
            responses: [200 => 'mixed', 400 => 'mixed', 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => 'mixed', 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function putByListName(
        ByListName $path,
        Put $query,
        ByListNamePut $body,
        ?Connector $connector = null,
    ): mixed {
        return self::call(
            method: Methods::PUT,
            uri: '/people/3/lists/{listName}',
            path: $path,
            query: $query,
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
            responses: [200 => 'mixed', 400 => 'mixed', 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => 'mixed', 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
