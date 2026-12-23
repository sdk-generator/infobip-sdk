<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, Bc185b494ef7059aff9d68589cd5338df2245f21add51cf1a96e9927af6e30d7PublicCnamStatus,
    E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Numbers2NumbersVoiceCnamStatusApi extends InfobipSDK
{
    public static function getByNumberKey(
        string $numberKey,
        ?Connector $connector = null,
    ): Bc185b494ef7059aff9d68589cd5338df2245f21add51cf1a96e9927af6e30d7PublicCnamStatus {
        /** @var Bc185b494ef7059aff9d68589cd5338df2245f21add51cf1a96e9927af6e30d7PublicCnamStatus $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/numbers/2/numbers/{numberKey}/voice/cnam/status',
            path: new UriParams(['numberKey' => $numberKey]),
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
            responses: [200 => Bc185b494ef7059aff9d68589cd5338df2245f21add51cf1a96e9927af6e30d7PublicCnamStatus::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
