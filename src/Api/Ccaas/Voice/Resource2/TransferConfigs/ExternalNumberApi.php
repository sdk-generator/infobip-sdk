<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Ccaas\Voice\Resource2\TransferConfigs;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, TransferToExternalConfigApiModel};
use \InfobipSDK\DTOs\Ccaas\Voice\Resource2\AccountRecordingConfig\Post\StatusResponse;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ExternalNumberApi extends InfobipSDK
{
    public static function get(
        ?Connector $connector = null,
    ): TransferToExternalConfigApiModel {
        /** @var TransferToExternalConfigApiModel $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/voice/2/transfer-configs/external-number',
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
            responses: [200 => TransferToExternalConfigApiModel::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => StatusResponse::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        TransferToExternalConfigApiModel $body,
        ?Connector $connector = null,
    ): TransferToExternalConfigApiModel {
        /** @var TransferToExternalConfigApiModel $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/ccaas/voice/2/transfer-configs/external-number',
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
            responses: [200 => TransferToExternalConfigApiModel::class, 400 => StatusResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
