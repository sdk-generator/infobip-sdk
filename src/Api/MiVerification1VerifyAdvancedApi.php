<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    AdvancedSilentMobileVerificationResponse200, AdvancedSilentMobileVerificationResponse400,
    AdvancedSilentMobileVerificationResponse422, AdvancedSilentMobileVerificationResponse500, PlatformErrorResponse,
    SmvVerifyAdvancedRequestDto
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MiVerification1VerifyAdvancedApi extends InfobipSDK
{
    public static function post(
        SmvVerifyAdvancedRequestDto $body,
        ?Connector $connector = null,
    ): AdvancedSilentMobileVerificationResponse200 {
        /** @var AdvancedSilentMobileVerificationResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mi/verification/1/verify/advanced',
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
            responses: [200 => AdvancedSilentMobileVerificationResponse200::class, 400 => AdvancedSilentMobileVerificationResponse400::class, 401 => PlatformErrorResponse::class, 403 => PlatformErrorResponse::class, 422 => AdvancedSilentMobileVerificationResponse422::class, 500 => AdvancedSilentMobileVerificationResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
