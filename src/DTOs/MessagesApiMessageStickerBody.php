<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiMessageBodyType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageStickerBody extends DTO
{
    #[Required]
    public MessagesApiMessageBodyType $type;

    #[Required, Length(min: 1)]
    public string $reference;
}
