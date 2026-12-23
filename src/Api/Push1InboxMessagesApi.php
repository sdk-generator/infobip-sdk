<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, DeletionAcceptedResponse};
use \InfobipSDK\Query\DeletePushInboxMessagesQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Push1InboxMessagesApi extends InfobipSDK
{
    public static function delete(
        ?DeletePushInboxMessagesQuery $query = null,
        ?Connector $connector = null,
    ): DeletionAcceptedResponse {
        /** @var DeletionAcceptedResponse $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/push/1/inbox/messages',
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
            responses: [202 => DeletionAcceptedResponse::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
