<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    CamaraNumberRecyclingCheckRequestDto, NumberRecyclingCheckResponse200, NumberRecyclingCheckResponse400,
    NumberRecyclingCheckResponse404, NumberRecyclingCheckResponse422, NumberRecyclingCheckResponse500,
    PlatformErrorResponse
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CamaraNumberRecyclingV02CheckApi extends InfobipSDK
{
    public static function post(
        CamaraNumberRecyclingCheckRequestDto $body,
        ?Connector $connector = null,
    ): NumberRecyclingCheckResponse200 {
        /** @var NumberRecyclingCheckResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/camara/number-recycling/v0.2/check',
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
            responses: [200 => NumberRecyclingCheckResponse200::class, 400 => NumberRecyclingCheckResponse400::class, 401 => PlatformErrorResponse::class, 403 => stdClass::class, 404 => NumberRecyclingCheckResponse404::class, 422 => NumberRecyclingCheckResponse422::class, 500 => NumberRecyclingCheckResponse500::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
