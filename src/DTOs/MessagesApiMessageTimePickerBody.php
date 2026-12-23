<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MessagesApiMessageBodyType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageTimePickerBody extends DTO
{
    #[Required]
    public MessagesApiMessageBodyType $type;

    public MessagesApiMessageTimePickerEvent $event;

    #[Pattern('')]
    public string $imageUrl;

    public string $subtext;

    #[Length(min: 1)]
    public string $text;
}
