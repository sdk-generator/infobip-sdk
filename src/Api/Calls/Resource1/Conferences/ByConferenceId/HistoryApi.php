<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Calls\Resource1\Conferences\ByConferenceId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, ConferenceLogResponse, WhatsappApiException};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class HistoryApi extends InfobipSDK
{
    public static function getByConferenceId(
        string $conferenceId,
        ?Connector $connector = null,
    ): ConferenceLogResponse {
        /** @var ConferenceLogResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/conferences/{conferenceId}/history',
            path: new UriParams(['conferenceId' => $conferenceId]),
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
            responses: [200 => ConferenceLogResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
