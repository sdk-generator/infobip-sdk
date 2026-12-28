<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Push\Resource1\Applications\ByApplicationCode;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ConfigurationResponse, ConfigurationsResponse, WhatsappApiException};
use \InfobipSDK\Path\Push\Resource1\Applications\ByApplicationCode\Configurations\ByConfigurationKey;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ConfigurationsApi extends InfobipSDK
{
    public static function getByApplicationCode(
        string $applicationCode,
        ?Connector $connector = null,
    ): ConfigurationsResponse {
        /** @var ConfigurationsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/push/1/applications/{applicationCode}/configurations',
            path: new UriParams(['applicationCode' => $applicationCode]),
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
            responses: [200 => ConfigurationsResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByApplicationCode(
        string $applicationCode,
        ?Connector $connector = null,
    ): ConfigurationResponse {
        /** @var ConfigurationResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/push/1/applications/{applicationCode}/configurations',
            path: new UriParams(['applicationCode' => $applicationCode]),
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
            responses: [200 => ConfigurationResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByApplicationCodeAndConfigurationKey(
        ByConfigurationKey $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/push/1/applications/{applicationCode}/configurations/{configurationKey}',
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
            responses: [204 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function getByApplicationCodeAndConfigurationKey(
        ByConfigurationKey $path,
        ?Connector $connector = null,
    ): ConfigurationResponse {
        /** @var ConfigurationResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/push/1/applications/{applicationCode}/configurations/{configurationKey}',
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
            responses: [200 => ConfigurationResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
