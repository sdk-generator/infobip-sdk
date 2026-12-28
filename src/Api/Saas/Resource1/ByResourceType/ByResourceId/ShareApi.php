<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Saas\Resource1\ByResourceType\ByResourceId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, ShareRequest, ShareResponse};
use \InfobipSDK\Path\Saas\Resource1\ByResourceType\ByResourceId\Share;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ShareApi extends InfobipSDK
{
    public static function postByResourceTypeAndResourceId(
        Share $path,
        ShareRequest $body,
        ?Connector $connector = null,
    ): ShareResponse {
        /** @var ShareResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/saas/1/{resourceType}/{resourceId}/share',
            path: $path,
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
                    'OAuth2' => [],
                ],
            ],
            responses: [202 => ShareResponse::class, 400 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
