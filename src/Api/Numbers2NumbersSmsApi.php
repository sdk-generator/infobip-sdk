<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MoConfiguration,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MoConfigurations,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553StoredMoConfiguration
};
use \InfobipSDK\Path\ConfigurationKeyNumberKeyPath;
use \InfobipSDK\Query\ListConfigurationsForNumberQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Numbers2NumbersSmsApi extends InfobipSDK
{
    public static function getByNumberKey(
        string $numberKey,
        ?ListConfigurationsForNumberQuery $query = null,
        ?Connector $connector = null,
    ): N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MoConfigurations {
        /** @var N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MoConfigurations $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/numbers/2/numbers/{numberKey}/sms',
            path: new UriParams(['numberKey' => $numberKey]),
            query: $query,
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
            responses: [200 => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MoConfigurations::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByNumberKey(
        string $numberKey,
        N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MoConfiguration $body,
        ?Connector $connector = null,
    ): N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553StoredMoConfiguration {
        /** @var N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553StoredMoConfiguration $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/numbers/2/numbers/{numberKey}/sms',
            path: new UriParams(['numberKey' => $numberKey]),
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
            responses: [200 => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553StoredMoConfiguration::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByNumberKey(
        string $numberKey,
        N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553StoredMoConfiguration $body,
        ?Connector $connector = null,
    ): N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553StoredMoConfiguration {
        /** @var N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553StoredMoConfiguration $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/numbers/2/numbers/{numberKey}/sms',
            path: new UriParams(['numberKey' => $numberKey]),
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
            responses: [200 => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553StoredMoConfiguration::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByNumberKeyAndConfigurationKey(
        ConfigurationKeyNumberKeyPath $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/numbers/2/numbers/{numberKey}/sms/{configurationKey}',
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
            responses: [204 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function getByNumberKeyAndConfigurationKey(
        ConfigurationKeyNumberKeyPath $path,
        ?Connector $connector = null,
    ): N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553StoredMoConfiguration {
        /** @var N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553StoredMoConfiguration $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/numbers/2/numbers/{numberKey}/sms/{configurationKey}',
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
            responses: [200 => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553StoredMoConfiguration::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
