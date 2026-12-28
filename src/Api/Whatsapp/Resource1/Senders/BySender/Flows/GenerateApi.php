<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Whatsapp\Resource1\Senders\BySender\Flows;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, GenerateFlowRequestApiData, GenerateFlowResponseApiData};
use \InfobipSDK\Path\Whatsapp\Resource1\Senders\BySender\Flows\Generate;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class GenerateApi extends InfobipSDK
{
    public static function postBySender(
        Generate $path,
        GenerateFlowRequestApiData $body,
        ?Connector $connector = null,
    ): GenerateFlowResponseApiData {
        /** @var GenerateFlowResponseApiData $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/whatsapp/1/senders/{sender}/flows/generate',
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
            responses: [200 => GenerateFlowResponseApiData::class, 400 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
