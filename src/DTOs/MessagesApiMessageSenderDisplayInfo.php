<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageSenderDisplayInfo extends DTO
{
    #[Pattern('')]
    public string $avatarUrl;

    #[Length(min: 0, max: 28)]
    public string $name;
}
