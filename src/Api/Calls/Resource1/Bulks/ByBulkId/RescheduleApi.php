<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Calls\Resource1\Bulks\ByBulkId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, BulkStatus, RescheduleRequest, WhatsappApiException};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RescheduleApi extends InfobipSDK
{
    public static function postByBulkId(
        string $bulkId,
        RescheduleRequest $body,
        ?Connector $connector = null,
    ): BulkStatus {
        /** @var BulkStatus $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/calls/1/bulks/{bulkId}/reschedule',
            path: new UriParams(['bulkId' => $bulkId]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'IBSSOTokenHeader' => [],
                ],
                [
                    'APIKeyHeader' => [],
                ],
                [
                    'Basic' => [],
                ],
                [
                    'OAuth2' => [],
                ],
            ],
            responses: [200 => BulkStatus::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
