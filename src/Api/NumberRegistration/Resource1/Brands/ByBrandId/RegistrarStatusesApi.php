<?php
declare(strict_types=1);

namespace InfobipSDK\Api\NumberRegistration\Resource1\Brands\ByBrandId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\BrandStatusArray;
use \InfobipSDK\DTOs\{ApiException, WhatsappApiException};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RegistrarStatusesApi extends InfobipSDK
{
    public static function getByBrandId(
        string $brandId,
        ?Connector $connector = null,
    ): BrandStatusArray {
        /** @var BrandStatusArray $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/number-registration/1/brands/{brandId}/registrar-statuses',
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
            responses: [200 => BrandStatusArray::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
