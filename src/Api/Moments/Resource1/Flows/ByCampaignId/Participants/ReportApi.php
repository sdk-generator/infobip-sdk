<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Moments\Resource1\Flows\ByCampaignId\Participants;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, FlowParticipantsReportResponse};
use \InfobipSDK\Query\Moments\Resource1\Flows\ByCampaignId\Participants\Report\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ReportApi extends InfobipSDK
{
    public static function getByCampaignId(
        int $campaignId,
        Get $query,
        ?Connector $connector = null,
    ): FlowParticipantsReportResponse {
        /** @var FlowParticipantsReportResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/moments/1/flows/{campaignId}/participants/report',
            path: new UriParams(['campaignId' => $campaignId]),
            query: $query,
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
            responses: [200 => FlowParticipantsReportResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => 'mixed', 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
