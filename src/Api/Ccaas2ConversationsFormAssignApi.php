<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{ApiException, N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse};
use \InfobipSDK\Query\AssignConversationFormQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class Ccaas2ConversationsFormAssignApi extends InfobipSDK
{
    public static function postByConversationId(
        string $conversationId,
        AssignConversationFormQuery $query,
        ?Connector $connector = null,
    ): N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse {
        /** @var N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/ccaas/2/conversations/{conversationId}/form/assign',
            path: new UriParams(['conversationId' => $conversationId]),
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
            responses: [200 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 400 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abStatusCodeResponse::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
