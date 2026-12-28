<?php
declare(strict_types=1);

namespace InfobipSDK\Api\NumberReputation\Resource1\Businesses\ByBusinessId\Numbers;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, HiyaPhoneJobPage, WhatsappApiException};
use \InfobipSDK\Query\NumberReputation\Resource1\Businesses\ByBusinessId\Numbers\Jobs\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class JobsApi extends InfobipSDK
{
    public static function getByBusinessId(
        string $businessId,
        ?Get $query = null,
        ?Connector $connector = null,
    ): HiyaPhoneJobPage {
        /** @var HiyaPhoneJobPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/number-reputation/1/businesses/{businessId}/numbers/jobs',
            path: new UriParams(['businessId' => $businessId]),
            query: $query,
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
            responses: [200 => HiyaPhoneJobPage::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 502 => WhatsappApiException::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
