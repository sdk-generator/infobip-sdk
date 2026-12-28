<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Markuplanguage\Resource1\Create\Post;

use \InfobipSDK\Collections\StringMap;
use \InfobipSDK\Enums\CallEndpointType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class SipEndpoint extends DTO
{
    public CallEndpointType $type;

    public StringMap $customHeaders;

    #[Required, Length(min: 1)]
    public string $sipTrunkId;

    #[Required, Length(min: 1)]
    public string $username;
}
