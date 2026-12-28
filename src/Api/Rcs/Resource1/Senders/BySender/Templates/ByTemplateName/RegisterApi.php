<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Rcs\Resource1\Senders\BySender\Templates\ByTemplateName;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, RcsRegisterTemplateRequest, RcsTemplate};
use \InfobipSDK\Path\Rcs\Resource1\Senders\BySender\Templates\ByTemplateName\Register;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RegisterApi extends InfobipSDK
{
    public static function patchBySenderAndTemplateName(
        Register $path,
        RcsRegisterTemplateRequest $body,
        ?Connector $connector = null,
    ): RcsTemplate {
        /** @var RcsTemplate $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/rcs/1/senders/{sender}/templates/{templateName}/register',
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
            responses: [200 => RcsTemplate::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
