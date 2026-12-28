<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Zalo\Resource2\Sender\BySender;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, EditTemplateRequest, EditTemplateResponse};
use \InfobipSDK\DTOs\Zalo\Resource2\Sender\BySender\Templates\Post\{CreateTemplateRequest, CreateTemplateResponse};
use \InfobipSDK\Path\Zalo\Resource2\Sender\BySender\Templates\ByTemplateName;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class TemplatesApi extends InfobipSDK
{
    public static function postBySender(
        string $sender,
        CreateTemplateRequest $body,
        ?Connector $connector = null,
    ): CreateTemplateResponse {
        /** @var CreateTemplateResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/zalo/2/sender/{sender}/templates',
            path: new UriParams(['sender' => $sender]),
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
            responses: [200 => CreateTemplateResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 409 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 502 => ApiError::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putBySenderAndTemplateName(
        ByTemplateName $path,
        EditTemplateRequest $body,
        ?Connector $connector = null,
    ): EditTemplateResponse {
        /** @var EditTemplateResponse $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/zalo/2/sender/{sender}/templates/{templateName}',
            path: $path,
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
            responses: [200 => EditTemplateResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 502 => ApiError::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
