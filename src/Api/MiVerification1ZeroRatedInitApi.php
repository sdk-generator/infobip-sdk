<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeInitZeroRatedRequestDto,
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse,
    InitiateZeroRatedSilentMobileVerificationResponse200, InitiateZeroRatedSilentMobileVerificationResponse400,
    InitiateZeroRatedSilentMobileVerificationResponse500
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MiVerification1ZeroRatedInitApi extends InfobipSDK
{
    public static function post(
        C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeInitZeroRatedRequestDto $body,
        ?Connector $connector = null,
    ): InitiateZeroRatedSilentMobileVerificationResponse200 {
        /** @var InitiateZeroRatedSilentMobileVerificationResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mi/verification/1/zero-rated/init',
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
            responses: [200 => InitiateZeroRatedSilentMobileVerificationResponse200::class, 400 => InitiateZeroRatedSilentMobileVerificationResponse400::class, 401 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse::class, 403 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse::class, 500 => InitiateZeroRatedSilentMobileVerificationResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
