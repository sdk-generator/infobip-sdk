<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeNinCheckRequestDto,
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse,
    CheckNationalIdentityNumberResponse200, CheckNationalIdentityNumberResponse400,
    CheckNationalIdentityNumberResponse422, CheckNationalIdentityNumberResponse500
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class MiNationalIdentityNumber1CheckApi extends InfobipSDK
{
    public static function post(
        C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeNinCheckRequestDto $body,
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
            responses: [200 => CheckNationalIdentityNumberResponse200::class, 400 => CheckNationalIdentityNumberResponse400::class, 401 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse::class, 403 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse::class, 422 => CheckNationalIdentityNumberResponse422::class, 500 => CheckNationalIdentityNumberResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
