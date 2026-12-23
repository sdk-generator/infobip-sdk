<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandAppealsResponse,
    N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class NumberRegistration1BrandsAppealsApi extends InfobipSDK
{
    public static function getByBrandId(
        string $brandId,
        ?Connector $connector = null,
    ): N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandAppealsResponse {
        /** @var N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandAppealsResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/number-registration/1/brands/{brandId}/appeals',
            path: new UriParams(['brandId' => $brandId]),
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
            responses: [200 => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandAppealsResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
