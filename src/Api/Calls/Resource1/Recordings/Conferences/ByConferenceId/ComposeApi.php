<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Calls\Resource1\Recordings\Conferences\ByConferenceId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, OnDemandComposition, WhatsappApiException};
use \InfobipSDK\DTOs\Calls\Resource1\Calls\ByCallId\Answer\Post\ActionResponse;
use \InfobipSDK\Query\Calls\Resource1\Recordings\Conferences\ByConferenceId\Compose\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ComposeApi extends InfobipSDK
{
    public static function postByConferenceId(
        string $conferenceId,
        OnDemandComposition|null $body = null,
        ?Post $query = null,
        ?Connector $connector = null,
    ): ActionResponse {
        /** @var ActionResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/calls/1/recordings/conferences/{conferenceId}/compose',
            path: new UriParams(['conferenceId' => $conferenceId]),
            query: $query,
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
            responses: [200 => ActionResponse::class, 400 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
