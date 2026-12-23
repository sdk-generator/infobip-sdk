<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, GetPlaceholdersApiResponse, StatusResponse2};
use \InfobipSDK\Path\TtsPurposePath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CcaasVoice2TtsOptionsPlaceholdersApi extends InfobipSDK
{
    public static function getByTtsPurpose(
        TtsPurposePath $path,
        ?Connector $connector = null,
    ): GetPlaceholdersApiResponse {
        /** @var GetPlaceholdersApiResponse $result */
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
            responses: [200 => GetPlaceholdersApiResponse::class, 400 => StatusResponse2::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => StatusResponse2::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
