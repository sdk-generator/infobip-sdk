<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiMessageMixedBodyItems;
use \InfobipSDK\Enums\MessagesApiMessageBodyType;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageMixedBody extends DTO
{
    #[Required]
    public MessagesApiMessageBodyType $type;

    #[Items(min: 1)]
    public MessagesApiMessageMixedBodyItems $items;
}
