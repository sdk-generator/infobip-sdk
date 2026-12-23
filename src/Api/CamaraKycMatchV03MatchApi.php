<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    CamaraKycMatchRequestDto, CamaraKycMatchResponseDto, KnowYourCustomerMatchResponse400,
    KnowYourCustomerMatchResponse404, KnowYourCustomerMatchResponse422, KnowYourCustomerMatchResponse500,
    PlatformErrorResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CamaraKycMatchV03MatchApi extends InfobipSDK
{
    public static function post(
        CamaraKycMatchRequestDto $body,
        ?Connector $connector = null,
    ): CamaraKycMatchResponseDto {
        /** @var CamaraKycMatchResponseDto $result */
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
            responses: [200 => CamaraKycMatchResponseDto::class, 400 => KnowYourCustomerMatchResponse400::class, 401 => PlatformErrorResponse::class, 403 => stdClass::class, 404 => KnowYourCustomerMatchResponse404::class, 422 => KnowYourCustomerMatchResponse422::class, 500 => KnowYourCustomerMatchResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
