<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, C477cb65646267e3f350bce7b433e9b56e5c28aa9ef21a75500a1337942923baCnam,
    E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Numbers2NumbersVoiceCnamApi extends InfobipSDK
{
    public static function deleteByNumberKey(
        string $numberKey,
        ?Connector $connector = null,
    ): C477cb65646267e3f350bce7b433e9b56e5c28aa9ef21a75500a1337942923baCnam {
        /** @var C477cb65646267e3f350bce7b433e9b56e5c28aa9ef21a75500a1337942923baCnam $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/numbers/2/numbers/{numberKey}/voice/cnam',
            path: new UriParams(['numberKey' => $numberKey]),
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
            responses: [200 => C477cb65646267e3f350bce7b433e9b56e5c28aa9ef21a75500a1337942923baCnam::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByNumberKey(
        string $numberKey,
        ?Connector $connector = null,
    ): C477cb65646267e3f350bce7b433e9b56e5c28aa9ef21a75500a1337942923baCnam {
        /** @var C477cb65646267e3f350bce7b433e9b56e5c28aa9ef21a75500a1337942923baCnam $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/numbers/2/numbers/{numberKey}/voice/cnam',
            path: new UriParams(['numberKey' => $numberKey]),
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
            responses: [200 => C477cb65646267e3f350bce7b433e9b56e5c28aa9ef21a75500a1337942923baCnam::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByNumberKey(
        string $numberKey,
        C477cb65646267e3f350bce7b433e9b56e5c28aa9ef21a75500a1337942923baCnam $body,
        ?Connector $connector = null,
    ): C477cb65646267e3f350bce7b433e9b56e5c28aa9ef21a75500a1337942923baCnam {
        /** @var C477cb65646267e3f350bce7b433e9b56e5c28aa9ef21a75500a1337942923baCnam $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/numbers/2/numbers/{numberKey}/voice/cnam',
            path: new UriParams(['numberKey' => $numberKey]),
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
            responses: [200 => C477cb65646267e3f350bce7b433e9b56e5c28aa9ef21a75500a1337942923baCnam::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByNumberKey(
        string $numberKey,
        C477cb65646267e3f350bce7b433e9b56e5c28aa9ef21a75500a1337942923baCnam $body,
        ?Connector $connector = null,
    ): C477cb65646267e3f350bce7b433e9b56e5c28aa9ef21a75500a1337942923baCnam {
        /** @var C477cb65646267e3f350bce7b433e9b56e5c28aa9ef21a75500a1337942923baCnam $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/numbers/2/numbers/{numberKey}/voice/cnam',
            path: new UriParams(['numberKey' => $numberKey]),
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
            responses: [200 => C477cb65646267e3f350bce7b433e9b56e5c28aa9ef21a75500a1337942923baCnam::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
