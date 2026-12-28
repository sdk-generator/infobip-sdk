<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Email\Resource1\Templates\ByTemplateId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, EmailTemplatePreviewRequest};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PreviewApi extends InfobipSDK
{
    public static function postByTemplateId(
        int $templateId,
        EmailTemplatePreviewRequest|null $body = null,
        ?Connector $connector = null,
    ): string {
        /** @var string $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/email/1/templates/{templateId}/preview',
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
            responses: [200 => 'string', 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
