<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Email\Resource1\IpManagement\Domains\ByDomainId;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, DomainIpPoolAssignApiRequest, DomainIpPoolUpdateApiRequest};
use \InfobipSDK\Path\Email\Resource1\IpManagement\Domains\ByDomainId\Pools;
use \InfobipSDK\Path\Email\Resource1\IpManagement\Domains\ByDomainId\Pools\ByPoolId;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class PoolsApi extends InfobipSDK
{
    public static function postByDomainId(
        Pools $path,
        DomainIpPoolAssignApiRequest $body,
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
        ByPoolId $path,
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
        ByPoolId $path,
        DomainIpPoolUpdateApiRequest $body,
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
