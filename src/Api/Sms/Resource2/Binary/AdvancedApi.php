<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Sms\Resource2\Binary;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, SMSAdvancedBinaryRequest, SMSResponse, WhatsappApiException};
use \InfobipSDK\Enums\Sms\Resource2\Binary\Advanced\Post\ContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class AdvancedApi extends InfobipSDK
{
    public static function post(
        SMSAdvancedBinaryRequest $body,
        ?ContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): SMSResponse {
        $connector = self::connection($connector);
        /** @var SMSResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/sms/2/binary/advanced',
            body: $body,
            contentType: $contentType->value ?? 'application/json',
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
            responses: [200 => ['application/json' => SMSResponse::class, 'application/xml' => SMSResponse::class], 400 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
