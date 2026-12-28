<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Calls\Resource1\Dialogs\ParentCall\ByParentCallId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, DialogResponse, DialogWithExistingCallsRequest, WhatsappApiException};
use \InfobipSDK\Path\Calls\Resource1\Dialogs\ParentCall\ByParentCallId\ChildCall\ByChildCallId;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ChildCallApi extends InfobipSDK
{
    public static function postByParentCallIdAndChildCallId(
        ByChildCallId $path,
        DialogWithExistingCallsRequest $body,
        ?Connector $connector = null,
    ): DialogResponse {
        /** @var DialogResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/calls/1/dialogs/parent-call/{parentCallId}/child-call/{childCallId}',
            path: $path,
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
            responses: [201 => DialogResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
