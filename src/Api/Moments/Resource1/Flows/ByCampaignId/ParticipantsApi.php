<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Moments\Resource1\Flows\ByCampaignId;

use \UnexpectedValueException;
use \stdClass;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    AddFlowParticipantsRequest, AddFlowParticipantsResponse, ApiException, ExceptionResponse, WhatsappApiException
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ParticipantsApi extends InfobipSDK
{
    public static function postByCampaignId(
        int $campaignId,
        AddFlowParticipantsRequest $body,
        ?Connector $connector = null,
    ): AddFlowParticipantsResponse {
        /** @var AddFlowParticipantsResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/moments/1/flows/{campaignId}/participants',
            path: new UriParams(['campaignId' => $campaignId]),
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
            responses: [200 => AddFlowParticipantsResponse::class, 400 => stdClass::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ExceptionResponse::class, 429 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
