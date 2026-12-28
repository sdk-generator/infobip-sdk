<?php
declare(strict_types=1);

namespace InfobipSDK\Api\People\Resource2\ContactInformation\Push\ByPushRegId;

use \UnexpectedValueException;
use \InfobipSDK\InfobipSDK;
use \InfobipSDK\DTOs\{
    ApiException, PushApiErrorResponse, PushUserPersonalizationRequest, PushUserPersonalizationResponse
};
use \InfobipSDK\Headers\People\Resource2\ContactInformation\Push\ByPushRegId\Personalize\Post as PersonalizePost;
use \InfobipSDK\Query\People\Resource2\ContactInformation\Push\ByPushRegId\Personalize\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class PersonalizeApi extends InfobipSDK
{
    public static function postByPushRegId(
        string $pushRegId,
        PushUserPersonalizationRequest $body,
        ?Post $query = null,
        PersonalizePost $headers = new PersonalizePost(),
        ?Connector $connector = null,
    ): PushUserPersonalizationResponse {
        /** @var PushUserPersonalizationResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/people/2/contactInformation/push/{pushRegId}/personalize',
            path: new UriParams(['pushRegId' => $pushRegId]),
            query: $query,
            headers: $headers,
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
            responses: [200 => PushUserPersonalizationResponse::class, 400 => PushApiErrorResponse::class, 401 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 403 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 404 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class], 500 => ['application/json' => ApiException::class, 'application/xml' => ApiException::class]],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
