<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    CreateNumberRetrievalDcqlRequestResponse400, CreateNumberRetrievalDcqlRequestResponse422,
    CreateNumberRetrievalDcqlRequestResponse500, DcqlUseCaseRequestDto, PlatformErrorResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CamaraNumberVerificationV2DcqlDevicePhoneNumberApi extends InfobipSDK
{
    public static function post(
        DcqlUseCaseRequestDto $body,
        ?Connector $connector = null,
    ): stdClass {
        /** @var stdClass $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/camara/number-verification/v2/dcql/device-phone-number',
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
            responses: [200 => stdClass::class, 400 => CreateNumberRetrievalDcqlRequestResponse400::class, 401 => PlatformErrorResponse::class, 403 => stdClass::class, 422 => CreateNumberRetrievalDcqlRequestResponse422::class, 500 => CreateNumberRetrievalDcqlRequestResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
