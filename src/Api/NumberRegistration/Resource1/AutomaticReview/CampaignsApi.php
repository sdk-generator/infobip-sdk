<?php
declare(strict_types=1);

namespace InfobipSDK\Api\NumberRegistration\Resource1\AutomaticReview;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiError, ReviewSubmissionResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CampaignsApi extends InfobipSDK
{
    public static function postByCampaignUuid(
        string $campaignUuid,
        ?Connector $connector = null,
    ): ReviewSubmissionResponse {
        /** @var ReviewSubmissionResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/number-registration/1/automatic-review/campaigns/{campaignUuid}',
            path: new UriParams(['campaignUuid' => $campaignUuid]),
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
            responses: [202 => ReviewSubmissionResponse::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 404 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 429 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
