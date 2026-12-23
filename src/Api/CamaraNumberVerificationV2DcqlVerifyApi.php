<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    CreateVerifyDcqlRequestResponse400, CreateVerifyDcqlRequestResponse422, CreateVerifyDcqlRequestResponse500,
    DcqlUseCaseRequestDto, PlatformErrorResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CamaraNumberVerificationV2DcqlVerifyApi extends InfobipSDK
{
    public static function post(
        DcqlUseCaseRequestDto $body,
        ?Connector $connector = null,
    ): stdClass {
        /** @var stdClass $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/camara/number-verification/v2/dcql/verify',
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
            responses: [200 => stdClass::class, 400 => CreateVerifyDcqlRequestResponse400::class, 401 => PlatformErrorResponse::class, 403 => stdClass::class, 422 => CreateVerifyDcqlRequestResponse422::class, 500 => CreateVerifyDcqlRequestResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
