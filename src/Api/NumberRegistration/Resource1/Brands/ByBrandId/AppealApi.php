<?php
declare(strict_types=1);

namespace InfobipSDK\Api\NumberRegistration\Resource1\Brands\ByBrandId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, BrandAppealRequest, BrandAppealResponse, WhatsappApiException};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class AppealApi extends InfobipSDK
{
    public static function postByBrandId(
        string $brandId,
        BrandAppealRequest $body,
        ?Connector $connector = null,
    ): BrandAppealResponse {
        /** @var BrandAppealResponse $result */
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
            responses: [202 => BrandAppealResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
