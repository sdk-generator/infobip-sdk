<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, MoReportsResponse};
use \InfobipSDK\Query\ReceivePushMessagesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Push1InboxReportsApi extends InfobipSDK
{
    public static function get(
        ?ReceivePushMessagesQuery $query = null,
        ?Connector $connector = null,
    ): MoReportsResponse {
        /** @var MoReportsResponse $result */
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
            responses: [200 => MoReportsResponse::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
