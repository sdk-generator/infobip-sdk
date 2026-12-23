<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{AdvancedTtsApiRequest, ApiException, StandardVoiceResponse2};
use \InfobipSDK\Enums\SendAdvancedVoiceTtsContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class Tts3AdvancedApi extends InfobipSDK
{
    public static function post(
        AdvancedTtsApiRequest $body,
        ?SendAdvancedVoiceTtsContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): StandardVoiceResponse2 {
        $connector = self::connection($connector);
        /** @var StandardVoiceResponse2 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/tts/3/advanced',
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
            responses: [200 => ['application/json' => StandardVoiceResponse2::class, 'application/xml' => StandardVoiceResponse2::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
