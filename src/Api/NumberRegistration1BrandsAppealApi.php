<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandAppealRequest,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandAppealResponse,
    N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class NumberRegistration1BrandsAppealApi extends InfobipSDK
{
    public static function postByBrandId(
        string $brandId,
        N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandAppealRequest $body,
        ?Connector $connector = null,
    ): N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandAppealResponse {
        /** @var N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandAppealResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/number-registration/1/brands/{brandId}/appeal',
            path: new UriParams(['brandId' => $brandId]),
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
            responses: [202 => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandAppealResponse::class, 400 => N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
