<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5MediaUploadResponse, UploadZaloMediaBody
};
use \InfobipSDK\Headers\GetZaloMediaResponse302Headers;
use \InfobipSDK\Path\MediaIdSenderPath759ea917;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class Zalo1SenderMediaApi extends InfobipSDK
{
    public static function postBySender(
        string $sender,
        UploadZaloMediaBody|null $body = null,
        ?Connector $connector = null,
    ): N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5MediaUploadResponse {
        /** @var N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5MediaUploadResponse $result */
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
            responses: [201 => N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5MediaUploadResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 502 => ApiError::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetZaloMediaResponse302Headers::fromResponse() HTTP 302
     */
    public static function getBySenderAndMediaId(
        MediaIdSenderPath759ea917 $path,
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
