<?php
declare(strict_types=1);

namespace InfobipSDK\Api;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTO\{
    ApiError,
    N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbResponseEnvelopeMessageResponse662462e207e90b95,
    N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotRequest
};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ViberBot1MessagesApi extends InfobipSDK
{
    public static function post(
        N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbViberBotRequest $body,
        ?Connector $connector = null,
    ): N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbResponseEnvelopeMessageResponse662462e207e90b95 {
        /** @var N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbResponseEnvelopeMessageResponse662462e207e90b95 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/viber-bot/1/messages',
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
            responses: [200 => N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbResponseEnvelopeMessageResponse662462e207e90b95::class, 400 => ApiError::class, 401 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 403 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class], 500 => ['application/json' => ApiError::class, 'application/xml' => ApiError::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
