<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, F92ed732784664dca5efb3669b03438e69cca5f33f4420f5b4996e58aa137657ImportResponse, ImportSaasResourceBody
};
use \InfobipSDK\Path\ResourceTypePath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Saas1ImportApi extends InfobipSDK
{
    public static function postByResourceType(
        ResourceTypePath $path,
        ImportSaasResourceBody|null $body = null,
        ?Connector $connector = null,
    ): F92ed732784664dca5efb3669b03438e69cca5f33f4420f5b4996e58aa137657ImportResponse {
        /** @var F92ed732784664dca5efb3669b03438e69cca5f33f4420f5b4996e58aa137657ImportResponse $result */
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
            responses: [200 => F92ed732784664dca5efb3669b03438e69cca5f33f4420f5b4996e58aa137657ImportResponse::class, 400 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
