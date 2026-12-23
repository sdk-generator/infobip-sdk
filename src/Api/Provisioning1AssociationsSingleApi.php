<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, E35a706fc99c4749296ef942f9e5af764730e23804a8d85886e3d0a3e3fc2340ApiException,
    N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bResourceAssociationResponse
};
use \InfobipSDK\Query\GetResourceAssociationQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Provisioning1AssociationsSingleApi extends InfobipSDK
{
    public static function get(
        GetResourceAssociationQuery $query,
        ?Connector $connector = null,
    ): N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bResourceAssociationResponse {
        /** @var N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bResourceAssociationResponse $result */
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
            responses: [200 => N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bResourceAssociationResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E35a706fc99c4749296ef942f9e5af764730e23804a8d85886e3d0a3e3fc2340ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
