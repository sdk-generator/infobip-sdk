<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, LaunchScenarioRequest, StandardVoiceResponse};
use \InfobipSDK\Enums\SendVoiceMessagesWithAnIvrScenarioContentType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\Headers;

final class VoiceIvr1MessagesApi extends InfobipSDK
{
    public static function post(
        LaunchScenarioRequest $body,
        ?SendVoiceMessagesWithAnIvrScenarioContentType $contentType = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): StandardVoiceResponse {
        $connector = self::connection($connector);
        /** @var StandardVoiceResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/voice/ivr/1/messages',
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
            responses: [200 => ['application/json' => StandardVoiceResponse::class, 'application/xml' => StandardVoiceResponse::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
