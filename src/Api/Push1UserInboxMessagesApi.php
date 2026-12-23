<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N1a371cd8f3283b37bf4803906b01cdcf51f31ded659ebcfe44c8dbb3c4785a4eApiException,
    N1fab3d191d736425211a5879d4b2241fa0e80b8ab68239ab74531b9b6408a7a8DeletionAcceptedResponse
};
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
    ): N1fab3d191d736425211a5879d4b2241fa0e80b8ab68239ab74531b9b6408a7a8DeletionAcceptedResponse {
        /** @var N1fab3d191d736425211a5879d4b2241fa0e80b8ab68239ab74531b9b6408a7a8DeletionAcceptedResponse $result */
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
            responses: [202 => N1fab3d191d736425211a5879d4b2241fa0e80b8ab68239ab74531b9b6408a7a8DeletionAcceptedResponse::class, 400 => N1a371cd8f3283b37bf4803906b01cdcf51f31ded659ebcfe44c8dbb3c4785a4eApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
