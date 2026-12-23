<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    A012797e45a148c14a09b350fd3670874eb3f365931c630a0c2efc32c7293ff3TokenRequestModel,
    A012797e45a148c14a09b350fd3670874eb3f365931c630a0c2efc32c7293ff3TokenResponseModel, ApiException
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Webrtc1TokenApi extends InfobipSDK
{
    public static function post(
        A012797e45a148c14a09b350fd3670874eb3f365931c630a0c2efc32c7293ff3TokenRequestModel $body,
        ?Connector $connector = null,
    ): A012797e45a148c14a09b350fd3670874eb3f365931c630a0c2efc32c7293ff3TokenResponseModel {
        /** @var A012797e45a148c14a09b350fd3670874eb3f365931c630a0c2efc32c7293ff3TokenResponseModel $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/webrtc/1/token',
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
            responses: [200 => A012797e45a148c14a09b350fd3670874eb3f365931c630a0c2efc32c7293ff3TokenResponseModel::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
