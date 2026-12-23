<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    AdvancedSilentMobileVerificationResponse200, AdvancedSilentMobileVerificationResponse400,
    AdvancedSilentMobileVerificationResponse422, AdvancedSilentMobileVerificationResponse500,
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse,
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeSmvVerifyAdvancedRequestDto
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MiVerification1VerifyAdvancedApi extends InfobipSDK
{
    public static function post(
        C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeSmvVerifyAdvancedRequestDto $body,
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
            responses: [200 => AdvancedSilentMobileVerificationResponse200::class, 400 => AdvancedSilentMobileVerificationResponse400::class, 401 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse::class, 403 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse::class, 422 => AdvancedSilentMobileVerificationResponse422::class, 500 => AdvancedSilentMobileVerificationResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
