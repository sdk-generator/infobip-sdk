<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93ApiStatusResponse,
    N265dbb28cc1ed1396ae9d1feb97047d1e9ccf99987cba8dbae6c3a765606751cApiException
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class Forms1FormsViewsApi extends InfobipSDK
{
    public static function postById(
        string $id,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93ApiStatusResponse {
        $connector = self::connection($connector);
        /** @var N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93ApiStatusResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/forms/1/forms/{id}/views',
            path: new UriParams(['id' => $id]),
            requirements: [
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => ['application/json' => N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93ApiStatusResponse::class, 'application/xml' => N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93ApiStatusResponse::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => N265dbb28cc1ed1396ae9d1feb97047d1e9ccf99987cba8dbae6c3a765606751cApiException::class, 'application/xml' => N265dbb28cc1ed1396ae9d1feb97047d1e9ccf99987cba8dbae6c3a765606751cApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
