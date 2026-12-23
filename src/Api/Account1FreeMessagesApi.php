<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N66067ae938b1b756af79ad29184e7a22de98929ca991ca01a0c74d258f22a0b6FreeMessagesResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Account1FreeMessagesApi extends InfobipSDK
{
    public static function get(
        ?Connector $connector = null,
    ): N66067ae938b1b756af79ad29184e7a22de98929ca991ca01a0c74d258f22a0b6FreeMessagesResponse {
        /** @var N66067ae938b1b756af79ad29184e7a22de98929ca991ca01a0c74d258f22a0b6FreeMessagesResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/account/1/free-messages',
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
            responses: [200 => N66067ae938b1b756af79ad29184e7a22de98929ca991ca01a0c74d258f22a0b6FreeMessagesResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
