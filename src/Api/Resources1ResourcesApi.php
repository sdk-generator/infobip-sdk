<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553AlphaResourceFilter,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553AppleResourceFilter,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553IbResourcesResponse,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberResourceFilter,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553OpenChannelResourceFilter,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553RcsResourceFilter,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ViberResourceFilter
};
use \InfobipSDK\Query\ListResourcesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Resources1ResourcesApi extends InfobipSDK
{
    public static function post(
        N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553AlphaResourceFilter|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553AppleResourceFilter|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberResourceFilter|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553OpenChannelResourceFilter|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553RcsResourceFilter|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ViberResourceFilter|null $body = null,
        ?ListResourcesQuery $query = null,
        ?Connector $connector = null,
    ): N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553IbResourcesResponse {
        /** @var N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553IbResourcesResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/resources/1/resources',
            query: $query,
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
            responses: [200 => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553IbResourcesResponse::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => null, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
