<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Numbers\Resource2\Numbers\ByNumberKey\Voice;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, Cnam, WhatsappApiException};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CnamApi extends InfobipSDK
{
    public static function deleteByNumberKey(
        string $numberKey,
        ?Connector $connector = null,
    ): Cnam {
        /** @var Cnam $result */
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
            responses: [200 => Cnam::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByNumberKey(
        string $numberKey,
        ?Connector $connector = null,
    ): Cnam {
        /** @var Cnam $result */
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
            responses: [200 => Cnam::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByNumberKey(
        string $numberKey,
        Cnam $body,
        ?Connector $connector = null,
    ): Cnam {
        /** @var Cnam $result */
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
            responses: [200 => Cnam::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByNumberKey(
        string $numberKey,
        Cnam $body,
        ?Connector $connector = null,
    ): Cnam {
        /** @var Cnam $result */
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
            responses: [200 => Cnam::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
