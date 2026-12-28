<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Forms\Resource1\Forms\ById;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ApiStatusResponse, WhatsappApiException};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class ViewsApi extends InfobipSDK
{
    public static function postById(
        string $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): ApiStatusResponse {
        $connector = self::connection($connector);
        /** @var ApiStatusResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/forms/1/forms/{id}/views',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => ['application/json' => ApiStatusResponse::class, 'application/xml' => ApiStatusResponse::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
