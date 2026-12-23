<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeNumberVerifyRequestDto,
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeNumberVerifyResponseDto, VerifyNumberResponse400,
    VerifyNumberResponse404, VerifyNumberResponse409, VerifyNumberResponse422, VerifyNumberResponse500
};
use \InfobipSDK\Headers\XCorrelatorHeaders5490614e;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CamaraNumberVerificationV0VerifyApi extends InfobipSDK
{
    public static function post(
        C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeNumberVerifyRequestDto $body,
        XCorrelatorHeaders5490614e $headers = new XCorrelatorHeaders5490614e(),
        ?Connector $connector = null,
    ): C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeNumberVerifyResponseDto {
        /** @var C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeNumberVerifyResponseDto $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/camara/number-verification/v0/verify',
            headers: $headers,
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
            responses: [200 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeNumberVerifyResponseDto::class, 400 => VerifyNumberResponse400::class, 401 => stdClass::class, 403 => stdClass::class, 404 => VerifyNumberResponse404::class, 409 => VerifyNumberResponse409::class, 422 => VerifyNumberResponse422::class, 500 => VerifyNumberResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
