<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, ApiException4, Create2faEmailMessageTemplateBody, Create2faEmailMessageTemplateResponse200,
    Create2faEmailMessageTemplateResponse2002, Update2faEmailMessageTemplateBody,
    Update2faEmailMessageTemplateResponse200, Update2faEmailMessageTemplateResponse2002
};
use \InfobipSDK\Enums\{Create2faEmailMessageTemplateContentType, Update2faEmailMessageTemplateContentType};
use \InfobipSDK\Path\AppIdMsgIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class N2fa2ApplicationsEmailMessagesApi extends InfobipSDK
{
    public static function postByAppId(
        string $appId,
        Create2faEmailMessageTemplateBody|null $body = null,
        ?Create2faEmailMessageTemplateContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Create2faEmailMessageTemplateResponse200|Create2faEmailMessageTemplateResponse2002 {
        $connector = self::connection($connector);
        /** @var Create2faEmailMessageTemplateResponse200|Create2faEmailMessageTemplateResponse2002 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/2fa/2/applications/{appId}/email/messages',
            path: new UriParams(['appId' => $appId]),
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'Basic' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => ['application/json' => Create2faEmailMessageTemplateResponse200::class, 'application/xml' => Create2faEmailMessageTemplateResponse2002::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => ApiException4::class, 'application/xml' => ApiException4::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => ApiException4::class, 'application/xml' => ApiException4::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByAppIdAndMsgId(
        AppIdMsgIdPath $path,
        Update2faEmailMessageTemplateBody|null $body = null,
        ?Update2faEmailMessageTemplateContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): Update2faEmailMessageTemplateResponse200|Update2faEmailMessageTemplateResponse2002 {
        $connector = self::connection($connector);
        /** @var Update2faEmailMessageTemplateResponse200|Update2faEmailMessageTemplateResponse2002 $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/2fa/2/applications/{appId}/email/messages/{msgId}',
            path: $path,
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'Basic' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => ['application/json' => Update2faEmailMessageTemplateResponse200::class, 'application/xml' => Update2faEmailMessageTemplateResponse2002::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => ApiException4::class, 'application/xml' => ApiException4::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => ApiException4::class, 'application/xml' => ApiException4::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
