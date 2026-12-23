<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, C18e27d419b307552daa9403b0085ee796da1a5e57e2a4e6fb73f406471574fcConferenceAndCall,
    E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException,
    N08fdb52de63aac13de3ed81c2cf06532bc7e9a861dae97f83fafd7a6d53a779eConnectWithNewCallRequest
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Calls1CallsConnectApi extends InfobipSDK
{
    public static function postByCallId(
        string $callId,
        N08fdb52de63aac13de3ed81c2cf06532bc7e9a861dae97f83fafd7a6d53a779eConnectWithNewCallRequest $body,
        ?Connector $connector = null,
    ): C18e27d419b307552daa9403b0085ee796da1a5e57e2a4e6fb73f406471574fcConferenceAndCall {
        /** @var C18e27d419b307552daa9403b0085ee796da1a5e57e2a4e6fb73f406471574fcConferenceAndCall $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/calls/1/calls/{callId}/connect',
            path: new UriParams(['callId' => $callId]),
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
            responses: [200 => C18e27d419b307552daa9403b0085ee796da1a5e57e2a4e6fb73f406471574fcConferenceAndCall::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
