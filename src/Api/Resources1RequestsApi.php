<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaResourceOrderApiDoc,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaResourceOrderRequestApiDoc,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberResourceOrderApiDoc,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberResourceOrderRequestApiDoc,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfPageResourceOrderApiDoc,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsSenderResourceOrderApiDoc,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsSenderResourceOrderRequestApiDoc,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfResourceOrderIdentifier,
    C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfUpdateResourceOrderRequest
};
use \InfobipSDK\Query\GetResourceRequestsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Request\UriParams;

final class Resources1RequestsApi extends InfobipSDK
{
    public static function get(
        ?GetResourceRequestsQuery $query = null,
        ?Connector $connector = null,
    ): C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfPageResourceOrderApiDoc {
        /** @var C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfPageResourceOrderApiDoc $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/resources/1/requests',
            query: $query,
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfPageResourceOrderApiDoc::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaResourceOrderRequestApiDoc|C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberResourceOrderRequestApiDoc|C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsSenderResourceOrderRequestApiDoc $body,
        ?Connector $connector = null,
    ): C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfResourceOrderIdentifier {
        /** @var C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfResourceOrderIdentifier $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/resources/1/requests',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [201 => C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfResourceOrderIdentifier::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Connector $connector = null,
    ): C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaResourceOrderApiDoc|C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberResourceOrderApiDoc|C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsSenderResourceOrderApiDoc {
        /** @var C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaResourceOrderApiDoc|C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberResourceOrderApiDoc|C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsSenderResourceOrderApiDoc $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/resources/1/requests/{id}',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => new Discriminator('type', ['ALPHANUMERIC_REGISTRATION' => C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaResourceOrderApiDoc::class, 'NUMBER_PURCHASE' => C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberResourceOrderApiDoc::class, 'RCS_SENDER_LAUNCH' => C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsSenderResourceOrderApiDoc::class]), 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchById(
        string $id,
        C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfUpdateResourceOrderRequest $body,
        ?Connector $connector = null,
    ): C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaResourceOrderApiDoc|C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberResourceOrderApiDoc|C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsSenderResourceOrderApiDoc {
        /** @var C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaResourceOrderApiDoc|C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberResourceOrderApiDoc|C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsSenderResourceOrderApiDoc $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/resources/1/requests/{id}',
            path: new UriParams(['id' => $id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => new Discriminator('type', ['ALPHANUMERIC_REGISTRATION' => C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfAlphaResourceOrderApiDoc::class, 'NUMBER_PURCHASE' => C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfNumberResourceOrderApiDoc::class, 'RCS_SENDER_LAUNCH' => C8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcfRcsSenderResourceOrderApiDoc::class]), 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
