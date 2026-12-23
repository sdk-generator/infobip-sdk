<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1AddSuppressionRequest,
    N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1DeleteSuppressionRequest,
    N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1SuppressionInfoPageResponse
};
use \InfobipSDK\Query\GetSuppressionsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Email1SuppressionsApi extends InfobipSDK
{
    public static function delete(
        N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1DeleteSuppressionRequest $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/email/1/suppressions',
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
            responses: [204 => null, 400 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }

    public static function get(
        GetSuppressionsQuery $query,
        ?Connector $connector = null,
    ): N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1SuppressionInfoPageResponse {
        /** @var N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1SuppressionInfoPageResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/email/1/suppressions',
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
            responses: [200 => N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1SuppressionInfoPageResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1AddSuppressionRequest $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/email/1/suppressions',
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
            responses: [204 => null, 400 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }
}
