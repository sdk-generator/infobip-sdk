<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Saas\Resource1\ByResourceType;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, ImportResponse};
use \InfobipSDK\DTOs\Saas\Resource1\ByResourceType\Import\Post;
use \InfobipSDK\Path\Saas\Resource1\ByResourceType\Import;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ImportApi extends InfobipSDK
{
    public static function postByResourceType(
        Import $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): ImportResponse {
        /** @var ImportResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/saas/1/{resourceType}/import',
            path: $path,
            body: $body,
            contentType: 'multipart/form-data',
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
            responses: [200 => ImportResponse::class, 400 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
