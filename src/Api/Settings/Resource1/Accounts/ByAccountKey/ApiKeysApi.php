<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Settings\Resource1\Accounts\ByAccountKey;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, ApiKeyResponse, ApiKeys, CreateApiKeyRequestV1, UpdateApiKeyRequestV1};
use \InfobipSDK\Path\Settings\Resource1\Accounts\ByAccountKey\ApiKeys\ByKey;
use \InfobipSDK\Query\Settings\Resource1\Accounts\ByAccountKey\ApiKeys\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ApiKeysApi extends InfobipSDK
{
    public static function getByAccountKey(
        string $accountKey,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ApiKeys {
        /** @var ApiKeys $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/settings/1/accounts/{accountKey}/api-keys',
            path: new UriParams(['accountKey' => $accountKey]),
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
            responses: [200 => ApiKeys::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByAccountKey(
        string $accountKey,
        CreateApiKeyRequestV1 $body,
        ?Connector $connector = null,
    ): ApiKeyResponse {
        /** @var ApiKeyResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/settings/1/accounts/{accountKey}/api-keys',
            path: new UriParams(['accountKey' => $accountKey]),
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
            responses: [201 => ApiKeyResponse::class, 400 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByAccountKeyAndKey(
        ByKey $path,
        ?Connector $connector = null,
    ): ApiKeyResponse {
        /** @var ApiKeyResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/settings/1/accounts/{accountKey}/api-keys/{key}',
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
            responses: [200 => ApiKeyResponse::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByAccountKeyAndKey(
        ByKey $path,
        UpdateApiKeyRequestV1 $body,
        ?Connector $connector = null,
    ): ApiKeyResponse {
        /** @var ApiKeyResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/settings/1/accounts/{accountKey}/api-keys/{key}',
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
                    'Basic' => [],
                ],
            ],
            responses: [200 => ApiKeyResponse::class, 400 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
