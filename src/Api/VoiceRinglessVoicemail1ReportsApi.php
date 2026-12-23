<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, DeliveryReports15};
use \InfobipSDK\Query\GetRinglessVoicemailReportsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class VoiceRinglessVoicemail1ReportsApi extends InfobipSDK
{
    public static function get(
        ?GetRinglessVoicemailReportsQuery $query = null,
        ?Connector $connector = null,
    ): DeliveryReports15 {
        /** @var DeliveryReports15 $result */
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
            responses: [200 => DeliveryReports15::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
