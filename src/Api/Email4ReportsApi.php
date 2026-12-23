<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, EmailDeliveryReports};
use \InfobipSDK\Query\GetOutboundEmailMessageDeliveryReportsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Email4ReportsApi extends InfobipSDK
{
    public static function get(
        ?GetOutboundEmailMessageDeliveryReportsQuery $query = null,
        ?Connector $connector = null,
    ): EmailDeliveryReports {
        /** @var EmailDeliveryReports $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/email/4/reports',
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
            responses: [200 => EmailDeliveryReports::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
