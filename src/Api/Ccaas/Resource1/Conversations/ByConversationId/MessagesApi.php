<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Ccaas\Resource1\Conversations\ByConversationId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, CreateMessageApiRequest, MessageApiResponse, MessageResultPage, StatusCodeResponse};
use \InfobipSDK\Query\Ccaas\Resource1\Conversations\ByConversationId\Messages\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class MessagesApi extends InfobipSDK
{
    public static function getByConversationId(
        string $conversationId,
        ?Get $query = null,
        ?Connector $connector = null,
    ): MessageResultPage {
        /** @var MessageResultPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/1/conversations/{conversationId}/messages',
            path: new UriParams(['conversationId' => $conversationId]),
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
            responses: [200 => MessageResultPage::class, 400 => StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByConversationId(
        string $conversationId,
        CreateMessageApiRequest $body,
        ?Connector $connector = null,
    ): MessageApiResponse {
        /** @var MessageApiResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/ccaas/1/conversations/{conversationId}/messages',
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
            responses: [200 => MessageApiResponse::class, 400 => StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
