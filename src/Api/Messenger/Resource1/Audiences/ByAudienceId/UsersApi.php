<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Messenger\Resource1\Audiences\ByAudienceId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, AudienceUsersRequest, AudienceUsersResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class UsersApi extends InfobipSDK
{
    public static function deleteByAudienceId(
        string $audienceId,
        AudienceUsersRequest $body,
        ?Connector $connector = null,
    ): AudienceUsersResponse {
        /** @var AudienceUsersResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/messenger/1/audiences/{audienceId}/users',
            path: new UriParams(['audienceId' => $audienceId]),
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
            responses: [200 => AudienceUsersResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByAudienceId(
        string $audienceId,
        AudienceUsersRequest $body,
        ?Connector $connector = null,
    ): AudienceUsersResponse {
        /** @var AudienceUsersResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/messenger/1/audiences/{audienceId}/users',
            path: new UriParams(['audienceId' => $audienceId]),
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
            responses: [200 => AudienceUsersResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
