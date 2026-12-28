<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Calls\Resource1;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, DialogPage, DialogRequest, DialogResponse, WhatsappApiException};
use \InfobipSDK\Query\Calls\Resource1\Dialogs\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class DialogsApi extends InfobipSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): DialogPage {
        /** @var DialogPage $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/dialogs',
            query: $query,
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
            responses: [200 => DialogPage::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function post(
        DialogRequest $body,
        ?Connector $connector = null,
    ): DialogResponse {
        /** @var DialogResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/calls/1/dialogs',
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
            responses: [201 => DialogResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => WhatsappApiException::class, 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByDialogId(
        string $dialogId,
        ?Connector $connector = null,
    ): DialogResponse {
        /** @var DialogResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/calls/1/dialogs/{dialogId}',
            path: new UriParams(['dialogId' => $dialogId]),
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
            responses: [200 => DialogResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => WhatsappApiException::class, 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
