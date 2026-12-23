<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, C18e27d419b307552daa9403b0085ee796da1a5e57e2a4e6fb73f406471574fcConference,
    E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException,
    N707907921d4508c2925eddc2449f10db322ecc083be424f87c50fe97ccd8be40ConnectRequest
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Calls1ConnectApi extends InfobipSDK
{
    public static function post(
        N707907921d4508c2925eddc2449f10db322ecc083be424f87c50fe97ccd8be40ConnectRequest $body,
        ?Connector $connector = null,
    ): C18e27d419b307552daa9403b0085ee796da1a5e57e2a4e6fb73f406471574fcConference {
        /** @var C18e27d419b307552daa9403b0085ee796da1a5e57e2a4e6fb73f406471574fcConference $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/calls/1/connect',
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
            responses: [200 => C18e27d419b307552daa9403b0085ee796da1a5e57e2a4e6fb73f406471574fcConference::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
