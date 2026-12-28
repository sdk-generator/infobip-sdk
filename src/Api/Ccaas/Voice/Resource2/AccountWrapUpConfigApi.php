<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Ccaas\Voice\Resource2;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{AccountWrapUpApiModel, ApiException};
use \InfobipSDK\DTOs\Ccaas\Voice\Resource2\AccountRecordingConfig\Post\StatusResponse;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AccountWrapUpConfigApi extends InfobipSDK
{
    public static function get(
        ?Connector $connector = null,
    ): AccountWrapUpApiModel {
        /** @var AccountWrapUpApiModel $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/ccaas/voice/2/account-wrap-up-config',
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
            responses: [200 => AccountWrapUpApiModel::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function put(
        AccountWrapUpApiModel $body,
        ?Connector $connector = null,
    ): AccountWrapUpApiModel {
        /** @var AccountWrapUpApiModel $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/ccaas/voice/2/account-wrap-up-config',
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
            responses: [200 => AccountWrapUpApiModel::class, 400 => StatusResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
