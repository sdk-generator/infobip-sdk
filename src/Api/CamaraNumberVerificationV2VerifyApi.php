<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    NumberVerifyResponseDto, NumberVerifyV2RequestDto, VerifyNumberV2Response400, VerifyNumberV2Response404,
    VerifyNumberV2Response409, VerifyNumberV2Response422, VerifyNumberV2Response500
};
use \InfobipSDK\Headers\XCorrelatorHeadersa5a1deda;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CamaraNumberVerificationV2VerifyApi extends InfobipSDK
{
    public static function post(
        NumberVerifyV2RequestDto $body,
        XCorrelatorHeadersa5a1deda $headers = new XCorrelatorHeadersa5a1deda(),
        ?Connector $connector = null,
    ): NumberVerifyResponseDto {
        /** @var NumberVerifyResponseDto $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/camara/number-verification/v2/verify',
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
            responses: [200 => NumberVerifyResponseDto::class, 400 => VerifyNumberV2Response400::class, 401 => stdClass::class, 403 => stdClass::class, 404 => VerifyNumberV2Response404::class, 409 => VerifyNumberV2Response409::class, 422 => VerifyNumberV2Response422::class, 500 => VerifyNumberV2Response500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
