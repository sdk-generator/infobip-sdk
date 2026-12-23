<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException,
    N7635fa9e013ed171bbe9743a6ca322c3b2b29e7574931e38f0de0bda9687aadfEmergencyAddressStatus
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Numbers2NumbersVoiceEmergencyServiceStatusApi extends InfobipSDK
{
    public static function getByNumberKey(
        string $numberKey,
        ?Connector $connector = null,
    ): N7635fa9e013ed171bbe9743a6ca322c3b2b29e7574931e38f0de0bda9687aadfEmergencyAddressStatus {
        /** @var N7635fa9e013ed171bbe9743a6ca322c3b2b29e7574931e38f0de0bda9687aadfEmergencyAddressStatus $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/numbers/2/numbers/{numberKey}/voice/emergency-service/status',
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
            responses: [200 => N7635fa9e013ed171bbe9743a6ca322c3b2b29e7574931e38f0de0bda9687aadfEmergencyAddressStatus::class, 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
