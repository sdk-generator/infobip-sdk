<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiException, N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException};
use \InfobipSDK\Headers\GetBrandEnhancedVetReportResponse200Headers;
use \InfobipSDK\Path\BrandIdVetIdPath80227f5d;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class NumberRegistration1BrandsVetsReportApi extends InfobipSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetBrandEnhancedVetReportResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByBrandIdAndVetId(
        BrandIdVetIdPath80227f5d $path,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
    ): ResponseInterface {
        /** @var ResponseInterface $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/number-registration/1/brands/{brandId}/vets/{vetId}/report',
            path: $path,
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
            stream: true,
            responses: [200 => ResponseInterface::class, 400 => N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N8b2121dcd8344af6f8ffd883d0b652fbff554e4dff3cace0de1953d2985a5758ApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
