<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Ccaas\Resource1\WebForms\ById;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, StatusCodeResponse, WebFormPostResponse, WebFormSubmissionApiRequest};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class SubmissionsApi extends InfobipSDK
{
    public static function postById(
        string $id,
        WebFormSubmissionApiRequest $body,
        ?Connector $connector = null,
    ): WebFormPostResponse {
        /** @var WebFormPostResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/ccaas/1/web-forms/{id}/submissions',
            path: new UriParams(['id' => $id]),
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
            responses: [200 => WebFormPostResponse::class, 400 => StatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => StatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
