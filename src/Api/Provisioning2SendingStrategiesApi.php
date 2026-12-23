<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError, N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1PageResponse,
    N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1SendingStrategyId,
    N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1SssRequestV2
};
use \InfobipSDK\Path\SendingStrategyIdPath;
use \InfobipSDK\Query\GetSendingStrategiesV2Query;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Provisioning2SendingStrategiesApi extends InfobipSDK
{
    public static function get(
        ?GetSendingStrategiesV2Query $query = null,
        ?Connector $connector = null,
    ): N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1PageResponse {
        /** @var N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1PageResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/provisioning/2/sending-strategies',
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
            responses: [200 => N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1PageResponse::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1SssRequestV2 $body,
        ?Connector $connector = null,
    ): N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1SendingStrategyId {
        /** @var N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1SendingStrategyId $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/provisioning/2/sending-strategies',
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
            responses: [201 => N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1SendingStrategyId::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteBySendingStrategyId(
        SendingStrategyIdPath $path,
        ?Connector $connector = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/provisioning/2/sending-strategies/{sendingStrategyId}',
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
            responses: [204 => null, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ApiError::class, 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        );
    }
}
