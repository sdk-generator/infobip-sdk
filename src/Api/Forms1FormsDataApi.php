<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\Collections\FormDataPayloadMap;
use \InfobipSDK\DTOs\{ApiException, ApiStatusResponse};
use \InfobipSDK\Enums\Forms\Resource1\Forms\ById\Data\PostContentType;
use \InfobipSDK\Headers\IbSubmissionFormCampaignIbSubmissionSourceHeaders;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Forms1FormsDataApi extends InfobipSDK
{
    public static function postById(
        string $id,
        FormDataPayloadMap $body,
        IbSubmissionFormCampaignIbSubmissionSourceHeaders $headers = new IbSubmissionFormCampaignIbSubmissionSourceHeaders(),
        ?PostContentType $contentType = null,
        ?Connector $connector = null,
    ): ApiStatusResponse {
        /** @var ApiStatusResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/forms/1/forms/{id}/data',
            path: new UriParams(['id' => $id]),
            headers: $headers,
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'APIKeyHeader' => [],
                ],
            ],
            responses: [200 => ['application/json' => ApiStatusResponse::class, 'application/xml' => ApiStatusResponse::class], 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
