<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Markuplanguage\Resource1\Create\Post;

use \InfobipSDK\Enums\CallEndpointType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WebsocketEndpoint extends DTO
{
    public CallEndpointType $type;

    public string $identifier;

    #[Required, Length(min: 1)]
    public string $websocketEndpointConfigId;
}
