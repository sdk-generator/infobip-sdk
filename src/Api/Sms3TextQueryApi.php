<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, SmsResponseEnvelope};
use \InfobipSDK\Query\SendSmsMessagesOverQueryParametersQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Sms3TextQueryApi extends InfobipSDK
{
    public static function get(
        SendSmsMessagesOverQueryParametersQuery $query,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): SmsResponseEnvelope {
        $connector = self::connection($connector);
        /** @var SmsResponseEnvelope $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/sms/3/text/query',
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
            responses: [200 => ['application/json' => SmsResponseEnvelope::class, 'application/xml' => SmsResponseEnvelope::class], 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
