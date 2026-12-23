<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, PageResponse2, StatusResponse2};
use \InfobipSDK\Query\GetTransferQueuesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CcaasVoice2TransferQueuesApi extends InfobipSDK
{
    public static function get(
        ?GetTransferQueuesQuery $query = null,
        ?Connector $connector = null,
    ): PageResponse2 {
        /** @var PageResponse2 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/voice/2/transfer/queues',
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
            responses: [200 => PageResponse2::class, 400 => StatusResponse2::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
