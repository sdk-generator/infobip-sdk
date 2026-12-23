<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeNiQueryRequestDto,
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse,
    QueryNumberIntelligenceResponse200, QueryNumberIntelligenceResponse400, QueryNumberIntelligenceResponse422,
    QueryNumberIntelligenceResponse500
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MiNumberIntelligence1QueryApi extends InfobipSDK
{
    public static function post(
        C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeNiQueryRequestDto $body,
        ?Connector $connector = null,
    ): QueryNumberIntelligenceResponse200 {
        /** @var QueryNumberIntelligenceResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mi/number-intelligence/1/query',
            body: $body,
            contentType: 'application/json',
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
            responses: [200 => QueryNumberIntelligenceResponse200::class, 400 => QueryNumberIntelligenceResponse400::class, 401 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse::class, 403 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse::class, 422 => QueryNumberIntelligenceResponse422::class, 500 => QueryNumberIntelligenceResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
