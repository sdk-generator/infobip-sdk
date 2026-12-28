<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\OpenChannelMessageBodyType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class OpenChannelTextMessageBody extends DTO
{
    public OpenChannelMessageBodyType $type;

    #[Required, Length(min: 1, max: 4096)]
    public string $text;
}
