<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, AttachmentLinkedArticleResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class KnowledgeBase1AttachmentsLinkedArticleApi extends InfobipSDK
{
    public static function getByAttachmentId(
        string $attachmentId,
        ?Connector $connector = null,
    ): AttachmentLinkedArticleResponse {
        /** @var AttachmentLinkedArticleResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/knowledge-base/1/attachments/{attachmentId}/linked-article',
            path: new UriParams(['attachmentId' => $attachmentId]),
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
            responses: [200 => AttachmentLinkedArticleResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
