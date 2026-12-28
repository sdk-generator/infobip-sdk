<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Provisioning\Resource1\Associations;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ResourceAssociationResponse, WhatsappApiException};
use \InfobipSDK\Query\Provisioning\Resource1\Associations\Single\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SingleApi extends InfobipSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): ResourceAssociationResponse {
        /** @var ResourceAssociationResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/provisioning/1/associations/single',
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
            responses: [200 => ResourceAssociationResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
