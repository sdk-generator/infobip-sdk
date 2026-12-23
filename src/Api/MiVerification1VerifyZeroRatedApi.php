<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    PlatformErrorResponse, VerifyZeroRatedRequestDto, ZeroRatedSilentMobileVerificationResponse200,
    ZeroRatedSilentMobileVerificationResponse400, ZeroRatedSilentMobileVerificationResponse422,
    ZeroRatedSilentMobileVerificationResponse500
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MiVerification1VerifyZeroRatedApi extends InfobipSDK
{
    public static function post(
        VerifyZeroRatedRequestDto $body,
        ?Connector $connector = null,
    ): ZeroRatedSilentMobileVerificationResponse200 {
        /** @var ZeroRatedSilentMobileVerificationResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mi/verification/1/verify/zero-rated',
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
            responses: [200 => ZeroRatedSilentMobileVerificationResponse200::class, 400 => ZeroRatedSilentMobileVerificationResponse400::class, 401 => PlatformErrorResponse::class, 403 => PlatformErrorResponse::class, 422 => ZeroRatedSilentMobileVerificationResponse422::class, 500 => ZeroRatedSilentMobileVerificationResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
