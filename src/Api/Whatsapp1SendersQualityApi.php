<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, WhatsAppSenderQualityResponse};
use \InfobipSDK\Query\GetWhatsappSendersQualityQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Whatsapp1SendersQualityApi extends InfobipSDK
{
    public static function get(
        GetWhatsappSendersQualityQuery $query,
        ?Connector $connector = null,
    ): WhatsAppSenderQualityResponse {
        /** @var WhatsAppSenderQualityResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/whatsapp/1/senders/quality',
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
            responses: [200 => WhatsAppSenderQualityResponse::class, 400 => ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
