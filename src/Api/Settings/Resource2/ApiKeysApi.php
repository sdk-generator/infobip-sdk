<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Settings\Resource2;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, ApiKey, CreateApiKeyRequest, GetApiKeysResponse, UpdateApiKeyRequest};
use \InfobipSDK\Path\Settings\Resource2\ApiKeys\ByApiKeyId\Get as ByApiKeyIdGet;
use \InfobipSDK\Query\Settings\Resource2\ApiKeys\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ApiKeysApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): GetApiKeysResponse {
        /** @var GetApiKeysResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/settings/2/api-keys',
            query: $query,
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [200 => GetApiKeysResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CreateApiKeyRequest $body,
        ?Connector $connector = null,
    ): ApiKey {
        /** @var ApiKey $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/settings/2/api-keys',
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
                    'Basic' => [],
                ],
            ],
            responses: [200 => ApiKey::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByApiKeyId(
        ByApiKeyIdGet $path,
        ?Connector $connector = null,
    ): ApiKey {
        /** @var ApiKey $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/settings/2/api-keys/{apiKeyId}',
            path: $path,
            requirements: [
                [
                    'OAuth2' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
            ],
            responses: [200 => ApiKey::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByApiKeyId(
        string $apiKeyId,
        UpdateApiKeyRequest $body,
        ?Connector $connector = null,
    ): ApiKey {
        /** @var ApiKey $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/settings/2/api-keys/{apiKeyId}',
            path: new UriParams(['apiKeyId' => $apiKeyId]),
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
                    'Basic' => [],
                ],
            ],
            responses: [200 => ApiKey::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
