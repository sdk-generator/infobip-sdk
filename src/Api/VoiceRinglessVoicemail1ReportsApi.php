<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiError, C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7DeliveryReports};
use \InfobipSDK\Query\GetRinglessVoicemailReportsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class VoiceRinglessVoicemail1ReportsApi extends InfobipSDK
{
    public static function get(
        ?GetRinglessVoicemailReportsQuery $query = null,
        ?Connector $connector = null,
    ): C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7DeliveryReports {
        /** @var C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7DeliveryReports $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/voice/ringless-voicemail/1/reports',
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
            responses: [200 => C458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7DeliveryReports::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
