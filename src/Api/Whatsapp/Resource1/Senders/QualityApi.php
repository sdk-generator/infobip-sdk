<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Whatsapp\Resource1\Senders;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, WhatsAppSenderQualityResponse, WhatsappApiException};
use \InfobipSDK\Query\Whatsapp\Resource1\Senders\Quality\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class QualityApi extends InfobipSDK
{
    public static function get(
        Get $query,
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
            responses: [200 => WhatsAppSenderQualityResponse::class, 400 => WhatsappApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
