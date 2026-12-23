<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse,
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeVerifyZeroRatedRequestDto,
    ZeroRatedSilentMobileVerificationResponse200, ZeroRatedSilentMobileVerificationResponse400,
    ZeroRatedSilentMobileVerificationResponse422, ZeroRatedSilentMobileVerificationResponse500
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MiVerification1VerifyZeroRatedApi extends InfobipSDK
{
    public static function post(
        C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeVerifyZeroRatedRequestDto $body,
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
            responses: [200 => ZeroRatedSilentMobileVerificationResponse200::class, 400 => ZeroRatedSilentMobileVerificationResponse400::class, 401 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse::class, 403 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse::class, 422 => ZeroRatedSilentMobileVerificationResponse422::class, 500 => ZeroRatedSilentMobileVerificationResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
