<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Email\Resource1\Templates\ByTemplateId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\AttachmentList;
use \InfobipSDK\DTOs\{ApiError, Base64EncodedFile};
use \InfobipSDK\DTOs\Email\Resource1\Templates\Post\Attachment;
use \InfobipSDK\Path\Email\Resource1\Templates\ByTemplateId\Attachments\ByAttachmentId;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class AttachmentsApi extends InfobipSDK
{
    public static function getByTemplateId(
        int $templateId,
        ?Connector $connector = null,
    ): AttachmentList {
        /** @var AttachmentList $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/email/1/templates/{templateId}/attachments',
            path: new UriParams(['templateId' => $templateId]),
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
            responses: [200 => AttachmentList::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function postByTemplateId(
        int $templateId,
        Base64EncodedFile|null $body = null,
        ?Connector $connector = null,
    ): Attachment {
        /** @var Attachment $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/email/1/templates/{templateId}/attachments',
            path: new UriParams(['templateId' => $templateId]),
            body: $body,
            contentType: 'multipart/form-data',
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
            responses: [201 => Attachment::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByTemplateIdAndAttachmentId(
        ByAttachmentId $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/email/1/templates/{templateId}/attachments/{attachmentId}',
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
            responses: [204 => null, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }
}
