<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ApiReportsResponse};
use \InfobipSDK\Query\GetEmailDeliveryReportsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Email1ReportsApi extends InfobipSDK
{
    public static function get(
        ?GetEmailDeliveryReportsQuery $query = null,
        ?Connector $connector = null,
    ): ApiReportsResponse {
        /** @var ApiReportsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/email/1/reports',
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
            responses: [200 => ApiReportsResponse::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
