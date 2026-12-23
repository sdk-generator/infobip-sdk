<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62RcsApiResponse,
    N7e9cb629dd52a85ce6e062228c85b37a768e3c9da7cd3bd0d9451171d2b14262ApiException,
    N808c7c71509cd326700719db91283dfccde220d396434fc49825c692ac7499fdRcsBulkSendTemplateRequest
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class OttRcs1MessageTemplateBulkApi extends InfobipSDK
{
    public static function post(
        N808c7c71509cd326700719db91283dfccde220d396434fc49825c692ac7499fdRcsBulkSendTemplateRequest $body,
        ?Connector $connector = null,
    ): B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62RcsApiResponse {
        /** @var B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62RcsApiResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/ott/rcs/1/message/template/bulk',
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
            responses: [200 => B839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62RcsApiResponse::class, 400 => N7e9cb629dd52a85ce6e062228c85b37a768e3c9da7cd3bd0d9451171d2b14262ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
