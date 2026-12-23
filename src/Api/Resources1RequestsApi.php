<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    ALPHANUMERICREGISTRATION2, ALPHANUMERICREGISTRATION3, ApiError, NUMBERPURCHASE2, NUMBERPURCHASE3,
    PageResourceOrderApiDoc, RCSSENDERLAUNCH2, RCSSENDERLAUNCH3, ResourceOrderIdentifier, UpdateResourceOrderRequest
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
        ALPHANUMERICREGISTRATION3|NUMBERPURCHASE3|RCSSENDERLAUNCH3 $body,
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
    ): ALPHANUMERICREGISTRATION2|NUMBERPURCHASE2|RCSSENDERLAUNCH2 {
        /** @var ALPHANUMERICREGISTRATION2|NUMBERPURCHASE2|RCSSENDERLAUNCH2 $result */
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
            responses: [200 => new Discriminator('type', ['ALPHANUMERIC_REGISTRATION' => ALPHANUMERICREGISTRATION2::class, 'NUMBER_PURCHASE' => NUMBERPURCHASE2::class, 'RCS_SENDER_LAUNCH' => RCSSENDERLAUNCH2::class]), 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function patchById(
        string $id,
        UpdateResourceOrderRequest $body,
        ?Connector $connector = null,
    ): ALPHANUMERICREGISTRATION2|NUMBERPURCHASE2|RCSSENDERLAUNCH2 {
        /** @var ALPHANUMERICREGISTRATION2|NUMBERPURCHASE2|RCSSENDERLAUNCH2 $result */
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
            responses: [200 => new Discriminator('type', ['ALPHANUMERIC_REGISTRATION' => ALPHANUMERICREGISTRATION2::class, 'NUMBER_PURCHASE' => NUMBERPURCHASE2::class, 'RCS_SENDER_LAUNCH' => RCSSENDERLAUNCH2::class]), 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
