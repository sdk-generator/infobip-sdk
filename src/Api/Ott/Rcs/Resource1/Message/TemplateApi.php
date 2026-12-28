<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Ott\Rcs\Resource1\Message;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, RcsApiResponse, RcsSendTemplateRequest, WhatsappApiException};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TemplateApi extends InfobipSDK
{
    public static function post(
        RcsSendTemplateRequest $body,
        ?Connector $connector = null,
    ): RcsApiResponse {
        /** @var RcsApiResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/ott/rcs/1/message/template',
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
            responses: [200 => RcsApiResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
