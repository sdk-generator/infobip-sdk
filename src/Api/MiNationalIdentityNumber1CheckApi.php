<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    CheckNationalIdentityNumberResponse200, CheckNationalIdentityNumberResponse400,
    CheckNationalIdentityNumberResponse422, CheckNationalIdentityNumberResponse500, NinCheckRequestDto,
    PlatformErrorResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MiNationalIdentityNumber1CheckApi extends InfobipSDK
{
    public static function post(
        NinCheckRequestDto $body,
        ?Connector $connector = null,
    ): CheckNationalIdentityNumberResponse200 {
        /** @var CheckNationalIdentityNumberResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/mi/national-identity-number/1/check',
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
            responses: [200 => CheckNationalIdentityNumberResponse200::class, 400 => CheckNationalIdentityNumberResponse400::class, 401 => PlatformErrorResponse::class, 403 => PlatformErrorResponse::class, 422 => CheckNationalIdentityNumberResponse422::class, 500 => CheckNationalIdentityNumberResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
