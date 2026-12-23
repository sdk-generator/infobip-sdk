<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \Closure;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiException, N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2UrlDeletionRequest};
use \InfobipSDK\Headers\GetWhatsappMediaMetadataResponse200Headers;
use \InfobipSDK\Path\MediaIdSenderPath81ad1408;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Whatsapp1SendersMediaApi extends InfobipSDK
{
    public static function deleteBySender(
        string $sender,
        N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2UrlDeletionRequest $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/whatsapp/1/senders/{sender}/media',
            path: new UriParams(['sender' => $sender]),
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
            responses: [204 => null, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function getBySenderAndMediaId(
        MediaIdSenderPath81ad1408 $path,
        ?Connector $connector = null,
    ): ResponseInterface|null {
        /** @var ResponseInterface|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/whatsapp/1/senders/{sender}/media/{mediaId}',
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
            responses: [200 => ResponseInterface::class, 302 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetWhatsappMediaMetadataResponse200Headers::fromResponse() HTTP 200
     */
    public static function headBySenderAndMediaId(
        MediaIdSenderPath81ad1408 $path,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::HEAD,
            uri: '/whatsapp/1/senders/{sender}/media/{mediaId}',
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
            responses: [200 => null, 401 => null, 403 => null, 404 => null, 429 => null, 500 => null],
            onResponse: $onResponse,
            connector: self::connection($connector),
        );
    }
}
