<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483MoReportsResponse,
    N18a8b746d2b3a8fcfed338bade07f6facb992e3867826d141a0e0ae5a3ba5642ApiException
};
use \InfobipSDK\Query\ReceivePushMessagesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Push1InboxReportsApi extends InfobipSDK
{
    public static function get(
        ?ReceivePushMessagesQuery $query = null,
        ?Connector $connector = null,
    ): C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483MoReportsResponse {
        /** @var C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483MoReportsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/push/1/inbox/reports',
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
            responses: [200 => C8cb45a488f0d2ea03cc082d0f61afb1c3b35cdd297a9f7abb6df8ac5619a483MoReportsResponse::class, 400 => N18a8b746d2b3a8fcfed338bade07f6facb992e3867826d141a0e0ae5a3ba5642ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
