<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Ccaas\Voice\Resource2\ByConversationId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\ApiException;
use \InfobipSDK\DTOs\Ccaas\Voice\Resource2\AccountRecordingConfig\Post\StatusResponse;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class UnholdApi extends InfobipSDK
{
    public static function patchByConversationId(
        string $conversationId,
        ?Connector $connector = null,
    ): StatusResponse {
        /** @var StatusResponse $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/ccaas/voice/2/{conversationId}/unhold',
            path: new UriParams(['conversationId' => $conversationId]),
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
            responses: [200 => StatusResponse::class, 400 => StatusResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => StatusResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
