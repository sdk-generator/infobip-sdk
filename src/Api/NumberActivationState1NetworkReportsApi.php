<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, PageReportMetadata};
use \InfobipSDK\Query\GetReportsMetadataQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class NumberActivationState1NetworkReportsApi extends InfobipSDK
{
    public static function get(
        ?GetReportsMetadataQuery $query = null,
        ?Connector $connector = null,
    ): PageReportMetadata {
        /** @var PageReportMetadata $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/number-activation-state/1/network-reports',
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
            responses: [200 => PageReportMetadata::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
