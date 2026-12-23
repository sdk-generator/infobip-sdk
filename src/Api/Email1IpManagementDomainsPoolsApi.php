<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6DomainIpPoolAssignApiRequest,
    N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6DomainIpPoolUpdateApiRequest
};
use \InfobipSDK\Path\{DomainIdPath, DomainIdPoolIdPath};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Email1IpManagementDomainsPoolsApi extends InfobipSDK
{
    public static function postByDomainId(
        DomainIdPath $path,
        N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6DomainIpPoolAssignApiRequest $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/email/1/ip-management/domains/{domainId}/pools',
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
            responses: [204 => null, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }

    public static function deleteByDomainIdAndPoolId(
        DomainIdPoolIdPath $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/email/1/ip-management/domains/{domainId}/pools/{poolId}',
            path: $path,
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
            responses: [204 => null, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }

    public static function putByDomainIdAndPoolId(
        DomainIdPoolIdPath $path,
        N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6DomainIpPoolUpdateApiRequest $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::PUT,
            uri: '/email/1/ip-management/domains/{domainId}/pools/{poolId}',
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
            responses: [204 => null, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }
}
