<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiException, N01b456ee89723218fe6e9044f9e602d2dda7aa7bf5bc0607681dd5bae7f811b9ApiException,
    N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980WhatsAppSenderQualityResponse
};
use \InfobipSDK\Query\GetWhatsappSendersQualityQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Whatsapp1SendersQualityApi extends InfobipSDK
{
    public static function get(
        GetWhatsappSendersQualityQuery $query,
        ?Connector $connector = null,
    ): N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980WhatsAppSenderQualityResponse {
        /** @var N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980WhatsAppSenderQualityResponse $result */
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
            responses: [200 => N6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980WhatsAppSenderQualityResponse::class, 400 => N01b456ee89723218fe6e9044f9e602d2dda7aa7bf5bc0607681dd5bae7f811b9ApiException::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 429 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
