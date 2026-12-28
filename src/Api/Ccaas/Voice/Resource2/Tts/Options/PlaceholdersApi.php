<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Ccaas\Voice\Resource2\Tts\Options;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, GetPlaceholdersApiResponse};
use \InfobipSDK\DTOs\Ccaas\Voice\Resource2\AccountRecordingConfig\Post\StatusResponse;
use \InfobipSDK\Path\Ccaas\Voice\Resource2\Tts\Options\Placeholders\ByTtsPurpose;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class PlaceholdersApi extends InfobipSDK
{
    public static function getByTtsPurpose(
        ByTtsPurpose $path,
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
            responses: [200 => GetPlaceholdersApiResponse::class, 400 => StatusResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => StatusResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
