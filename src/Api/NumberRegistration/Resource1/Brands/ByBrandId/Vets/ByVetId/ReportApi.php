<?php
declare(strict_types=1);

namespace InfobipSDK\Api\NumberRegistration\Resource1\Brands\ByBrandId\Vets\ByVetId;

use \Closure;
use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, WhatsappApiException};
use \InfobipSDK\Headers\NumberRegistration\Resource1\Brands\ByBrandId\Vets\ByVetId\Report\Get\Response200;
use \InfobipSDK\Path\NumberRegistration\Resource1\Brands\ByBrandId\Vets\ByVetId\Report;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ReportApi extends InfobipSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function getByBrandIdAndVetId(
        Report $path,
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
            responses: [200 => ResponseInterface::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            onResponse: $onResponse,
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
