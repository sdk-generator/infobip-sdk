<?php
declare(strict_types=1);

namespace InfobipSDK\Api\KakaoBrandMessages\Resource1\Templates;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, GetTemplateResponse};
use \InfobipSDK\Query\KakaoBrandMessages\Resource1\Templates\Single\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SingleApi extends InfobipSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): GetTemplateResponse {
        /** @var GetTemplateResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/kakao-brand-messages/1/templates/single',
            query: $query,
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
            responses: [200 => GetTemplateResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
