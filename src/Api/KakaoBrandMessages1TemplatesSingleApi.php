<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiError, N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbGetTemplateResponse};
use \InfobipSDK\Query\GetBrandMessageTemplateQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class KakaoBrandMessages1TemplatesSingleApi extends InfobipSDK
{
    public static function get(
        GetBrandMessageTemplateQuery $query,
        ?Connector $connector = null,
    ): N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbGetTemplateResponse {
        /** @var N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbGetTemplateResponse $result */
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
            responses: [200 => N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbGetTemplateResponse::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
