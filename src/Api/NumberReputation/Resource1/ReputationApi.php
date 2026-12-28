<?php
declare(strict_types=1);

namespace InfobipSDK\Api\NumberReputation\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, HiyaReputationListResponse, PublicCheckReputationRequest, WhatsappApiException};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ReputationApi extends InfobipSDK
{
    public static function post(
        PublicCheckReputationRequest $body,
        ?Connector $connector = null,
    ): HiyaReputationListResponse {
        /** @var HiyaReputationListResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/number-reputation/1/reputation',
            body: $body,
            contentType: 'application/json',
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
            responses: [200 => HiyaReputationListResponse::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 502 => WhatsappApiException::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
