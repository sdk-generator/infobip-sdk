<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    PlatformErrorResponse, SmvVerifySynchronousRequestDto, SynchronousSilentMobileVerificationResponse200,
    SynchronousSilentMobileVerificationResponse400, SynchronousSilentMobileVerificationResponse422,
    SynchronousSilentMobileVerificationResponse500
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MiVerification1VerifySynchronousApi extends InfobipSDK
{
    public static function post(
        SmvVerifySynchronousRequestDto $body,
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
            responses: [200 => SynchronousSilentMobileVerificationResponse200::class, 400 => SynchronousSilentMobileVerificationResponse400::class, 401 => PlatformErrorResponse::class, 403 => PlatformErrorResponse::class, 422 => SynchronousSilentMobileVerificationResponse422::class, 500 => SynchronousSilentMobileVerificationResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
