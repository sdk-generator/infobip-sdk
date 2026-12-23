<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraKycMatchRequestDto,
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraKycMatchResponseDto,
    C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse,
    KnowYourCustomerMatchResponse400, KnowYourCustomerMatchResponse404, KnowYourCustomerMatchResponse422,
    KnowYourCustomerMatchResponse500
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CamaraKycMatchV03MatchApi extends InfobipSDK
{
    public static function post(
        C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraKycMatchRequestDto $body,
        ?Connector $connector = null,
    ): C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraKycMatchResponseDto {
        /** @var C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraKycMatchResponseDto $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/camara/kyc-match/v0.3/match',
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
            responses: [200 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraKycMatchResponseDto::class, 400 => KnowYourCustomerMatchResponse400::class, 401 => C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aePlatformErrorResponse::class, 403 => stdClass::class, 404 => KnowYourCustomerMatchResponse404::class, 422 => KnowYourCustomerMatchResponse422::class, 500 => KnowYourCustomerMatchResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
