<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Ccaas\Resource2\Conversations\ByConversationId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, DispositionBasicInfoApiResponse, StatusCodeResponse, UpsertDispositionApiRequest};
use \InfobipSDK\Path\Ccaas\Resource2\Conversations\ByConversationId\Form\ById;
use \InfobipSDK\Query\Ccaas\Resource2\Conversations\ByConversationId\Form\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class FormApi extends InfobipSDK
{
    public static function getByConversationId(
        string $conversationId,
        ?Get $query = null,
        ?Connector $connector = null,
    ): DispositionBasicInfoApiResponse {
        /** @var DispositionBasicInfoApiResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/2/conversations/{conversationId}/form',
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
            responses: [200 => DispositionBasicInfoApiResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => StatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByConversationId(
        string $conversationId,
        UpsertDispositionApiRequest $body,
        ?Connector $connector = null,
    ): StatusCodeResponse {
        /** @var StatusCodeResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/ccaas/2/conversations/{conversationId}/form',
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
            responses: [200 => StatusCodeResponse::class, 400 => StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => StatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByConversationIdAndId(
        ById $path,
        ?Connector $connector = null,
    ): StatusCodeResponse {
        /** @var StatusCodeResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/ccaas/2/conversations/{conversationId}/form/{id}',
            path: $path,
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
            responses: [200 => StatusCodeResponse::class, 400 => StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => StatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
