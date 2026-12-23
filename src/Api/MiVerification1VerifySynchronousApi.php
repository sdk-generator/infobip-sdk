<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse,
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeSmvVerifySynchronousRequestDto,
    SynchronousSilentMobileVerificationResponse200, SynchronousSilentMobileVerificationResponse400,
    SynchronousSilentMobileVerificationResponse422, SynchronousSilentMobileVerificationResponse500
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MiVerification1VerifySynchronousApi extends InfobipSDK
{
    public static function post(
        C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeSmvVerifySynchronousRequestDto $body,
        ?Connector $connector = null,
    ): SynchronousSilentMobileVerificationResponse200 {
        /** @var SynchronousSilentMobileVerificationResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mi/verification/1/verify/synchronous',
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
            responses: [200 => SynchronousSilentMobileVerificationResponse200::class, 400 => SynchronousSilentMobileVerificationResponse400::class, 401 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse::class, 403 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse::class, 422 => SynchronousSilentMobileVerificationResponse422::class, 500 => SynchronousSilentMobileVerificationResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
