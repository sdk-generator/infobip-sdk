<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiEventRequest,
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fResponseEnvelopeMessageResponsea432a1a9180a763e
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MessagesApi1EventsApi extends InfobipSDK
{
    public static function post(
        N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiEventRequest $body,
        ?Connector $connector = null,
    ): N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fResponseEnvelopeMessageResponsea432a1a9180a763e {
        /** @var N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fResponseEnvelopeMessageResponsea432a1a9180a763e $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/messages-api/1/events',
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
            responses: [200 => N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fResponseEnvelopeMessageResponsea432a1a9180a763e::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
