<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Markuplanguage\Resource1\Create\Post;

use \InfobipSDK\Enums\CallEndpointType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WebRtcEndpoint extends DTO
{
    public CallEndpointType $type;

    public string $displayName;

    #[Required, Length(min: 1)]
    public string $identity;
}
