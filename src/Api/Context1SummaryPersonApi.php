<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cPersonSummaryApiResponse
};
use \InfobipSDK\Path\PersonIdPathd5fc2069;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Context1SummaryPersonApi extends InfobipSDK
{
    public static function getByPersonId(
        PersonIdPathd5fc2069 $path,
        ?Connector $connector = null,
    ): N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cPersonSummaryApiResponse {
        /** @var N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cPersonSummaryApiResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/context/1/summary/person/{personId}',
            path: $path,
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
            responses: [200 => N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cPersonSummaryApiResponse::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
