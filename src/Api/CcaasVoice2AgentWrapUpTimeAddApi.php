<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, StatusResponse2};
use \InfobipSDK\Path\AgentIdSecondsPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CcaasVoice2AgentWrapUpTimeAddApi extends InfobipSDK
{
    public static function patchByAgentIdAndSeconds(
        AgentIdSecondsPath $path,
        ?Connector $connector = null,
    ): StatusResponse2 {
        /** @var StatusResponse2 $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/ccaas/voice/2/agent/{agentId}/wrap-up-time/add/{seconds}',
            path: $path,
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
            responses: [200 => StatusResponse2::class, 400 => StatusResponse2::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
