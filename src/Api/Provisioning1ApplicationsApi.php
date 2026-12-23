<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, E35a706fc99c4749296ef942f9e5af764730e23804a8d85886e3d0a3e3fc2340ApiException,
    N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bApplication,
    N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bModifyApplication,
    N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bPageApplication
};
use \InfobipSDK\Path\ApplicationIdPath;
use \InfobipSDK\Query\{FailOnLinkedResourcesQuery, PageSizeQuery1ef9c95f};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Provisioning1ApplicationsApi extends InfobipSDK
{
    public static function get(
        ?PageSizeQuery1ef9c95f $query = null,
        ?Connector $connector = null,
    ): N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bPageApplication {
        /** @var N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bPageApplication $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/provisioning/1/applications',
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
            responses: [200 => N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bPageApplication::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bApplication $body,
        ?Connector $connector = null,
    ): mixed {
        return self::call(
            method: Methods::POST,
            uri: '/provisioning/1/applications',
            body: $body,
            contentType: 'application/json',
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
            responses: [201 => 'mixed', 400 => E35a706fc99c4749296ef942f9e5af764730e23804a8d85886e3d0a3e3fc2340ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 409 => E35a706fc99c4749296ef942f9e5af764730e23804a8d85886e3d0a3e3fc2340ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function deleteByApplicationId(
        ApplicationIdPath $path,
        ?FailOnLinkedResourcesQuery $query = null,
        ?Connector $connector = null,
    ): mixed {
        return self::call(
            method: Methods::DELETE,
            uri: '/provisioning/1/applications/{applicationId}',
            path: $path,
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
            responses: [200 => 'mixed', 400 => E35a706fc99c4749296ef942f9e5af764730e23804a8d85886e3d0a3e3fc2340ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }

    public static function getByApplicationId(
        ApplicationIdPath $path,
        ?Connector $connector = null,
    ): N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bApplication {
        /** @var N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bApplication $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/provisioning/1/applications/{applicationId}',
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
            responses: [200 => N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bApplication::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E35a706fc99c4749296ef942f9e5af764730e23804a8d85886e3d0a3e3fc2340ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function putByApplicationId(
        ApplicationIdPath $path,
        N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bModifyApplication $body,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::PUT,
            uri: '/provisioning/1/applications/{applicationId}',
            path: $path,
            body: $body,
            contentType: 'application/json',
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
            responses: [204 => null, 400 => E35a706fc99c4749296ef942f9e5af764730e23804a8d85886e3d0a3e3fc2340ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E35a706fc99c4749296ef942f9e5af764730e23804a8d85886e3d0a3e3fc2340ApiException::class, 409 => E35a706fc99c4749296ef942f9e5af764730e23804a8d85886e3d0a3e3fc2340ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        );
    }
}
