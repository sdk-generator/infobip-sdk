<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ConfigurationResponse,
    C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ConfigurationsResponse,
    N18a8b746d2b3a8fcfed338bade07f6facb992e3867826d141a0e0ae5a3ba5642ApiException
};
use \InfobipSDK\Path\ApplicationCodeConfigurationKeyPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Push1ApplicationsConfigurationsApi extends InfobipSDK
{
    public static function getByApplicationCode(
        string $applicationCode,
        ?Connector $connector = null,
    ): C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ConfigurationsResponse {
        /** @var C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ConfigurationsResponse $result */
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
            responses: [200 => C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ConfigurationsResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N18a8b746d2b3a8fcfed338bade07f6facb992e3867826d141a0e0ae5a3ba5642ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByApplicationCode(
        string $applicationCode,
        ?Connector $connector = null,
    ): C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ConfigurationResponse {
        /** @var C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ConfigurationResponse $result */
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
            responses: [200 => C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ConfigurationResponse::class, 400 => N18a8b746d2b3a8fcfed338bade07f6facb992e3867826d141a0e0ae5a3ba5642ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N18a8b746d2b3a8fcfed338bade07f6facb992e3867826d141a0e0ae5a3ba5642ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByApplicationCodeAndConfigurationKey(
        ApplicationCodeConfigurationKeyPath $path,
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
            responses: [204 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N18a8b746d2b3a8fcfed338bade07f6facb992e3867826d141a0e0ae5a3ba5642ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function getByApplicationCodeAndConfigurationKey(
        ApplicationCodeConfigurationKeyPath $path,
        ?Connector $connector = null,
    ): C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ConfigurationResponse {
        /** @var C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ConfigurationResponse $result */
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
            responses: [200 => C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483ConfigurationResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N18a8b746d2b3a8fcfed338bade07f6facb992e3867826d141a0e0ae5a3ba5642ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
