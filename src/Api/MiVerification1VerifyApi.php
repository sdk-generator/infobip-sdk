<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    PlatformErrorResponse, SilentMobileVerificationResponse200, SilentMobileVerificationResponse400,
    SilentMobileVerificationResponse422, SilentMobileVerificationResponse500, SmvVerifyRequestDto
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MiVerification1VerifyApi extends InfobipSDK
{
    public static function post(
        SmvVerifyRequestDto $body,
        ?Connector $connector = null,
    ): SilentMobileVerificationResponse200 {
        /** @var SilentMobileVerificationResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mi/verification/1/verify',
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
            responses: [200 => SilentMobileVerificationResponse200::class, 400 => SilentMobileVerificationResponse400::class, 401 => PlatformErrorResponse::class, 403 => PlatformErrorResponse::class, 422 => SilentMobileVerificationResponse422::class, 500 => SilentMobileVerificationResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
