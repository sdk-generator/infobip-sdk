<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Resources\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, PageResourceOrderApiDoc, ResourceOrderIdentifier, UpdateResourceOrderRequest};
use \InfobipSDK\DTOs\Resources\Resource1\Requests\Get\{
    AlphaResourceOrderApiDoc, NumberResourceOrderApiDoc, RcsSenderResourceOrderApiDoc
};
use \InfobipSDK\DTOs\Resources\Resource1\Requests\Post\{
    AlphaResourceOrderRequestApiDoc, NumberResourceOrderRequestApiDoc, RcsSenderResourceOrderRequestApiDoc
};
use \InfobipSDK\Query\Resources\Resource1\Requests\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Request\UriParams;

final class RequestsApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): PageResourceOrderApiDoc {
        /** @var PageResourceOrderApiDoc $result */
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
            responses: [200 => PageResourceOrderApiDoc::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        AlphaResourceOrderRequestApiDoc|NumberResourceOrderRequestApiDoc|RcsSenderResourceOrderRequestApiDoc $body,
        ?Connector $connector = null,
    ): ResourceOrderIdentifier {
        /** @var ResourceOrderIdentifier $result */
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
            responses: [201 => ResourceOrderIdentifier::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getById(
        string $id,
        ?Connector $connector = null,
    ): AlphaResourceOrderApiDoc|NumberResourceOrderApiDoc|RcsSenderResourceOrderApiDoc {
        /** @var AlphaResourceOrderApiDoc|NumberResourceOrderApiDoc|RcsSenderResourceOrderApiDoc $result */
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
            responses: [200 => new Discriminator('type', ['ALPHANUMERIC_REGISTRATION' => AlphaResourceOrderApiDoc::class, 'NUMBER_PURCHASE' => NumberResourceOrderApiDoc::class, 'RCS_SENDER_LAUNCH' => RcsSenderResourceOrderApiDoc::class]), 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchById(
        string $id,
        UpdateResourceOrderRequest $body,
        ?Connector $connector = null,
    ): AlphaResourceOrderApiDoc|NumberResourceOrderApiDoc|RcsSenderResourceOrderApiDoc {
        /** @var AlphaResourceOrderApiDoc|NumberResourceOrderApiDoc|RcsSenderResourceOrderApiDoc $result */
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
            responses: [200 => new Discriminator('type', ['ALPHANUMERIC_REGISTRATION' => AlphaResourceOrderApiDoc::class, 'NUMBER_PURCHASE' => NumberResourceOrderApiDoc::class, 'RCS_SENDER_LAUNCH' => RcsSenderResourceOrderApiDoc::class]), 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
