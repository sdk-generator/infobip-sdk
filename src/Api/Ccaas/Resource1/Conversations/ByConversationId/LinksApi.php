<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Ccaas\Resource1\Conversations\ByConversationId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, LinkedConversations, StatusCodeResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class LinksApi extends InfobipSDK
{
    public static function getByConversationId(
        string $conversationId,
        ?Connector $connector = null,
    ): LinkedConversations {
        /** @var LinkedConversations $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/1/conversations/{conversationId}/links',
            path: new UriParams(['conversationId' => $conversationId]),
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
            responses: [200 => LinkedConversations::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => StatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
