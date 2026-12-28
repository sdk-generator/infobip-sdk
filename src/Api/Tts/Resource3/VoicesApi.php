<?php
declare(strict_types=1);

namespace InfobipSDK\Api\Tts\Resource3;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{ApiException, GetVoicesResponse, WhatsappApiException};
use \InfobipSDK\Query\Tts\Resource3\Voices\ByLanguage\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\{Headers, UriParams};

final class VoicesApi extends InfobipSDK
{
    public static function getByLanguage(
        string $language,
        ?Get $query = null,
        ?Headers $headers = null,
        ?Connector $connector = null,
    ): GetVoicesResponse {
        $connector = self::connection($connector);
        /** @var GetVoicesResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/tts/3/voices/{language}',
            path: new UriParams(['language' => $language]),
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
            responses: [200 => ['application/json' => GetVoicesResponse::class, 'application/xml' => GetVoicesResponse::class], 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '4XX' => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], '5XX' => ['application/json' => WhatsappApiException::class, 'application/xml' => WhatsappApiException::class]],
            headers: $headers ?? (isset($connector->headers['accept']) ? null : new Headers(['Accept' => 'application/json, application/xml'])),
            connector: $connector,
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
