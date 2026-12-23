<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    NiQueryRequestDto, PlatformErrorResponse, QueryNumberIntelligenceResponse200, QueryNumberIntelligenceResponse400,
    QueryNumberIntelligenceResponse422, QueryNumberIntelligenceResponse500
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MiNumberIntelligence1QueryApi extends InfobipSDK
{
    public static function post(
        NiQueryRequestDto $body,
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
            responses: [200 => QueryNumberIntelligenceResponse200::class, 400 => QueryNumberIntelligenceResponse400::class, 401 => PlatformErrorResponse::class, 403 => PlatformErrorResponse::class, 422 => QueryNumberIntelligenceResponse422::class, 500 => QueryNumberIntelligenceResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
