<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ConversationEventApiRequest,
    E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Ccaas1ConversationsEventsApi extends InfobipSDK
{
    public static function postByConversationId(
        string $conversationId,
        E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ConversationEventApiRequest $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::POST,
            uri: '/ccaas/1/conversations/{conversationId}/events',
            path: new UriParams(['conversationId' => $conversationId]),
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
            responses: [200 => null, 400 => E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
