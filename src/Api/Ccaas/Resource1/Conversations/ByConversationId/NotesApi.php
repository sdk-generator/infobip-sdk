<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Ccaas\Resource1\Conversations\ByConversationId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, CreateNoteApiRequest, NoteApiResponse, NoteResultPage, StatusCodeResponse};
use \InfobipSDK\Path\Ccaas\Resource1\Conversations\ByConversationId\Notes\ByNoteId;
use \InfobipSDK\Query\Ccaas\Resource1\Conversations\ByConversationId\Notes\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class NotesApi extends InfobipSDK
{
    public static function getByConversationId(
        string $conversationId,
        ?Get $query = null,
        ?Connector $connector = null,
    ): NoteResultPage {
        /** @var NoteResultPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/1/conversations/{conversationId}/notes',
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
            responses: [200 => NoteResultPage::class, 400 => StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByConversationId(
        string $conversationId,
        CreateNoteApiRequest $body,
        ?Connector $connector = null,
    ): NoteApiResponse {
        /** @var NoteApiResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/ccaas/1/conversations/{conversationId}/notes',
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
            responses: [200 => NoteApiResponse::class, 400 => StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByConversationIdAndNoteId(
        ByNoteId $path,
        ?Connector $connector = null,
    ): NoteApiResponse {
        /** @var NoteApiResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/1/conversations/{conversationId}/notes/{noteId}',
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
            responses: [200 => NoteApiResponse::class, 400 => StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
