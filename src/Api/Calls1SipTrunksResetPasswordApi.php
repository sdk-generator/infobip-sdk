<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException,
    N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fSipTrunkAuthenticatedResetPasswordResponse,
    N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fSipTrunkRegisteredResetPasswordResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Request\UriParams;

final class Calls1SipTrunksResetPasswordApi extends InfobipSDK
{
    public static function postBySipTrunkId(
        string $sipTrunkId,
        ?Connector $connector = null,
    ): N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fSipTrunkAuthenticatedResetPasswordResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fSipTrunkRegisteredResetPasswordResponse {
        /** @var N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fSipTrunkAuthenticatedResetPasswordResponse|N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fSipTrunkRegisteredResetPasswordResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/calls/1/sip-trunks/{sipTrunkId}/reset-password',
            path: new UriParams(['sipTrunkId' => $sipTrunkId]),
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
            responses: [200 => new Discriminator('type', ['AUTHENTICATED' => N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fSipTrunkAuthenticatedResetPasswordResponse::class, 'REGISTERED' => N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616fSipTrunkRegisteredResetPasswordResponse::class]), 400 => E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
