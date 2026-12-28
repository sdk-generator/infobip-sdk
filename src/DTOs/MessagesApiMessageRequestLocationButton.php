<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiMessageButtonType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageRequestLocationButton extends DTO
{
    #[Required]
    public MessagesApiMessageButtonType $type;

    public string $postbackData;

    public string $text;
}
