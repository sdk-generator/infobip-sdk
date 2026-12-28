<?php
declare(strict_types=1);

namespace InfobipSDK\Api\People\Resource2\Persons\ByPersonId\Lists\ByListName;

use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\People\Resource2\Persons\ByPersonId\Lists\ByListName\Items\Post;
use \InfobipSDK\DTOs\ApiException;
use \InfobipSDK\Path\People\Resource2\Persons\ByPersonId\Lists\ByListName\Items;
use \InfobipSDK\Path\People\Resource2\Persons\ByPersonId\Lists\ByListName\Items\ByItemId;
use \InfobipSDK\Query\People\Resource2\Persons\ByPersonId\Lists\ByListName\Items\{Delete, Get};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ItemsApi extends InfobipSDK
{
    public static function deleteByPersonIdAndListName(
        Items $path,
        Delete $query,
        ?Connector $connector = null,
    ): mixed {
        return self::call(
            method: Methods::DELETE,
            uri: '/people/2/persons/{personId}/lists/{listName}/items',
            path: $path,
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

    public static function getByPersonIdAndListName(
        Items $path,
        Get $query,
        ?Connector $connector = null,
    ): mixed {
        return self::call(
            method: Methods::GET,
            uri: '/people/2/persons/{personId}/lists/{listName}/items',
            path: $path,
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

    public static function postByPersonIdAndListName(
        Items $path,
        Post $body,
        ?Connector $connector = null,
    ): mixed {
        return self::call(
            method: Methods::POST,
            uri: '/people/2/persons/{personId}/lists/{listName}/items',
            path: $path,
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

    public static function patchByPersonIdAndListNameAndItemId(
        ByItemId $path,
        stdClass $body,
        ?Connector $connector = null,
    ): mixed {
        return self::call(
            method: Methods::PATCH,
            uri: '/people/2/persons/{personId}/lists/{listName}/items/{itemId}',
            path: $path,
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

    public static function putByPersonIdAndListNameAndItemId(
        ByItemId $path,
        stdClass $body,
        ?Connector $connector = null,
    ): mixed {
        return self::call(
            method: Methods::PUT,
            uri: '/people/2/persons/{personId}/lists/{listName}/items/{itemId}',
            path: $path,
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
