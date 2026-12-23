<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, DeletionAcceptedResponse};
use \InfobipSDK\Query\DeletePushInboxUserMessageQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Push1UserInboxMessagesApi extends InfobipSDK
{
    public static function deleteByExternalUserId(
        string $externalUserId,
        ?DeletePushInboxUserMessageQuery $query = null,
        ?Connector $connector = null,
    ): DeletionAcceptedResponse {
        /** @var DeletionAcceptedResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/push/1/user/{externalUserId}/inbox/messages',
            path: new UriParams(['externalUserId' => $externalUserId]),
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
            responses: [202 => DeletionAcceptedResponse::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
