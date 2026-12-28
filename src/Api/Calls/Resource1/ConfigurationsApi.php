<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Calls\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    ApiException, CallsConfigurationCreateRequest, CallsConfigurationPage, CallsConfigurationResponse,
    CallsConfigurationUpdateRequest, WhatsappApiException
};
use \InfobipSDK\Query\Calls\Resource1\Configurations\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ConfigurationsApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): CallsConfigurationPage {
        /** @var CallsConfigurationPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/configurations',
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
            responses: [200 => CallsConfigurationPage::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        CallsConfigurationCreateRequest $body,
        ?Connector $connector = null,
    ): CallsConfigurationResponse {
        /** @var CallsConfigurationResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/calls/1/configurations',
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
            responses: [201 => CallsConfigurationResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByCallsConfigurationId(
        string $callsConfigurationId,
        ?Connector $connector = null,
    ): CallsConfigurationResponse {
        /** @var CallsConfigurationResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/calls/1/configurations/{callsConfigurationId}',
            path: new UriParams(['callsConfigurationId' => $callsConfigurationId]),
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
            responses: [200 => CallsConfigurationResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByCallsConfigurationId(
        string $callsConfigurationId,
        ?Connector $connector = null,
    ): CallsConfigurationResponse {
        /** @var CallsConfigurationResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/configurations/{callsConfigurationId}',
            path: new UriParams(['callsConfigurationId' => $callsConfigurationId]),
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
            responses: [200 => CallsConfigurationResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByCallsConfigurationId(
        string $callsConfigurationId,
        CallsConfigurationUpdateRequest $body,
        ?Connector $connector = null,
    ): CallsConfigurationResponse {
        /** @var CallsConfigurationResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/calls/1/configurations/{callsConfigurationId}',
            path: new UriParams(['callsConfigurationId' => $callsConfigurationId]),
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
            responses: [200 => CallsConfigurationResponse::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
