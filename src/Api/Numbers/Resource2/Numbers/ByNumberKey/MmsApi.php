<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Numbers\Resource2\Numbers\ByNumberKey;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, MmsConfiguration, MmsConfigurations};
use \InfobipSDK\Path\Numbers\Resource2\Numbers\ByNumberKey\Mms\ByConfigurationKey;
use \InfobipSDK\Query\Numbers\Resource2\Numbers\ByNumberKey\Mms\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class MmsApi extends InfobipSDK
{
    public static function getByNumberKey(
        string $numberKey,
        ?Get $query = null,
        ?Connector $connector = null,
    ): MmsConfigurations {
        /** @var MmsConfigurations $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/numbers/2/numbers/{numberKey}/mms',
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
            responses: [200 => MmsConfigurations::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByNumberKey(
        string $numberKey,
        MmsConfiguration $body,
        ?Connector $connector = null,
    ): MmsConfiguration {
        /** @var MmsConfiguration $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/numbers/2/numbers/{numberKey}/mms',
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
            responses: [200 => MmsConfiguration::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByNumberKeyAndConfigurationKey(
        ByConfigurationKey $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/numbers/2/numbers/{numberKey}/mms/{configurationKey}',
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
            responses: [204 => null, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function getByNumberKeyAndConfigurationKey(
        ByConfigurationKey $path,
        ?Connector $connector = null,
    ): MmsConfiguration {
        /** @var MmsConfiguration $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/numbers/2/numbers/{numberKey}/mms/{configurationKey}',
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
            responses: [200 => MmsConfiguration::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByNumberKeyAndConfigurationKey(
        ByConfigurationKey $path,
        MmsConfiguration $body,
        ?Connector $connector = null,
    ): MmsConfiguration {
        /** @var MmsConfiguration $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/numbers/2/numbers/{numberKey}/mms/{configurationKey}',
            path: $path,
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
            responses: [200 => MmsConfiguration::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
