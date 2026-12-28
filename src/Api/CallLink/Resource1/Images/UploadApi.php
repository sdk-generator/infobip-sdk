<?php
declare(strict_types=1);

namespace InfobipSDK\Api\CallLink\Resource1\Images;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ImageResponse, WhatsappApiException};
use \InfobipSDK\DTOs\CallLink\Resource1\Images\Upload\ByType\Post;
use \InfobipSDK\Path\CallLink\Resource1\Images\Upload\ByType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class UploadApi extends InfobipSDK
{
    public static function postByType(
        ByType $path,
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
            responses: [201 => ImageResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
