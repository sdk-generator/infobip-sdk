<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Zalo\Resource1\Sender\BySender;

use \Closure;
use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, MediaUploadResponse};
use \InfobipSDK\DTOs\Zalo\Resource1\Sender\BySender\Media\Post;
use \InfobipSDK\Headers\Zalo\Resource1\Sender\BySender\Media\ByMediaId\Get\Response302;
use \InfobipSDK\Path\Zalo\Resource1\Sender\BySender\Media\ByMediaId;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class MediaApi extends InfobipSDK
{
    public static function postBySender(
        string $sender,
        Post|null $body = null,
        ?Connector $connector = null,
    ): MediaUploadResponse {
        /** @var MediaUploadResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/zalo/1/sender/{sender}/media',
            path: new UriParams(['sender' => $sender]),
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
            responses: [201 => MediaUploadResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 502 => ApiError::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response302::fromResponse() HTTP 302
     */
    public static function getBySenderAndMediaId(
        ByMediaId $path,
        ?Headers $headers = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ResponseInterface|null {
        $connector = self::connection($connector);
        /** @var ResponseInterface|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/zalo/1/sender/{sender}/media/{mediaId}',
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
            stream: true,
            responses: [200 => ['image/jpeg' => ResponseInterface::class, 'image/png' => ResponseInterface::class], 302 => null, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 410 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'image/jpeg, image/png'])),
            onResponse: $onResponse,
            connector: $connector,
        );
        return $result;
    }
}
