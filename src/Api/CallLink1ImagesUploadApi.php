<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ImageResponse};
use \InfobipSDK\DTOs\CallLink\Resource1\Images\Upload\ByType\Post;
use \InfobipSDK\Path\TypePath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CallLink1ImagesUploadApi extends InfobipSDK
{
    public static function postByType(
        TypePath $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): ImageResponse {
        /** @var ImageResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/call-link/1/images/upload/{type}',
            path: $path,
            body: $body,
            contentType: 'multipart/form-data',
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
            responses: [201 => ImageResponse::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
