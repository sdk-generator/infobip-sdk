<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866GetPlaceholdersApiResponse,
    B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse
};
use \InfobipSDK\Path\TtsPurposePath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CcaasVoice2TtsOptionsPlaceholdersApi extends InfobipSDK
{
    public static function getByTtsPurpose(
        TtsPurposePath $path,
        ?Connector $connector = null,
    ): B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866GetPlaceholdersApiResponse {
        /** @var B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866GetPlaceholdersApiResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/voice/2/tts/options/placeholders/{ttsPurpose}',
            path: $path,
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866GetPlaceholdersApiResponse::class, 400 => B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866StatusResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
