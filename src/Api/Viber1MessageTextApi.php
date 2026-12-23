<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N255235e6822dc92d5cc7957b8b662dded0a769ad7b7082a765f4f30895636e11ApiException,
    N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488BulkMessageInfo,
    N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488BulkTextMessage
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Viber1MessageTextApi extends InfobipSDK
{
    public static function post(
        N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488BulkTextMessage $body,
        ?Connector $connector = null,
    ): N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488BulkMessageInfo {
        /** @var N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488BulkMessageInfo $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/viber/1/message/text',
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
            responses: [200 => N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488BulkMessageInfo::class, 400 => N255235e6822dc92d5cc7957b8b662dded0a769ad7b7082a765f4f30895636e11ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
