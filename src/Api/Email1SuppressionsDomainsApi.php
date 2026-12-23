<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiError, N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1DomainInfoPageResponse};
use \InfobipSDK\Query\GetDomainsQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Email1SuppressionsDomainsApi extends InfobipSDK
{
    public static function get(
        ?GetDomainsQuery $query = null,
        ?Connector $connector = null,
    ): N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1DomainInfoPageResponse {
        /** @var N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1DomainInfoPageResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/email/1/suppressions/domains',
            query: $query,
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
            responses: [200 => N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1DomainInfoPageResponse::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
