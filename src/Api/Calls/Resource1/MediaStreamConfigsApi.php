<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Calls\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    ApiException, MediaStreamConfigPage, MediaStreamingConfigRequest, MediaStreamingConfigResponse,
    WebsocketEndpointConfigRequest, WebsocketEndpointConfigResponse, WhatsappApiException
};
use \InfobipSDK\Query\Calls\Resource1\MediaStreamConfigs\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Request\UriParams;

final class MediaStreamConfigsApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): MediaStreamConfigPage {
        /** @var MediaStreamConfigPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/media-stream-configs',
            query: $query,
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => MediaStreamConfigPage::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        MediaStreamingConfigRequest|WebsocketEndpointConfigRequest $body,
        ?Connector $connector = null,
    ): MediaStreamingConfigResponse|WebsocketEndpointConfigResponse {
        /** @var MediaStreamingConfigResponse|WebsocketEndpointConfigResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/calls/1/media-stream-configs',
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
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [201 => new Discriminator('type', ['MEDIA_STREAMING' => MediaStreamingConfigResponse::class, 'WEBSOCKET_ENDPOINT' => WebsocketEndpointConfigResponse::class]), 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByMediaStreamConfigId(
        string $mediaStreamConfigId,
        ?Connector $connector = null,
    ): MediaStreamingConfigResponse|WebsocketEndpointConfigResponse {
        /** @var MediaStreamingConfigResponse|WebsocketEndpointConfigResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/calls/1/media-stream-configs/{mediaStreamConfigId}',
            path: new UriParams(['mediaStreamConfigId' => $mediaStreamConfigId]),
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => new Discriminator('type', ['MEDIA_STREAMING' => MediaStreamingConfigResponse::class, 'WEBSOCKET_ENDPOINT' => WebsocketEndpointConfigResponse::class]), 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByMediaStreamConfigId(
        string $mediaStreamConfigId,
        ?Connector $connector = null,
    ): MediaStreamingConfigResponse|WebsocketEndpointConfigResponse {
        /** @var MediaStreamingConfigResponse|WebsocketEndpointConfigResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/media-stream-configs/{mediaStreamConfigId}',
            path: new UriParams(['mediaStreamConfigId' => $mediaStreamConfigId]),
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => new Discriminator('type', ['MEDIA_STREAMING' => MediaStreamingConfigResponse::class, 'WEBSOCKET_ENDPOINT' => WebsocketEndpointConfigResponse::class]), 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByMediaStreamConfigId(
        string $mediaStreamConfigId,
        MediaStreamingConfigRequest|WebsocketEndpointConfigRequest $body,
        ?Connector $connector = null,
    ): MediaStreamingConfigResponse|WebsocketEndpointConfigResponse {
        /** @var MediaStreamingConfigResponse|WebsocketEndpointConfigResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/calls/1/media-stream-configs/{mediaStreamConfigId}',
            path: new UriParams(['mediaStreamConfigId' => $mediaStreamConfigId]),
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
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => new Discriminator('type', ['MEDIA_STREAMING' => MediaStreamingConfigResponse::class, 'WEBSOCKET_ENDPOINT' => WebsocketEndpointConfigResponse::class]), 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
