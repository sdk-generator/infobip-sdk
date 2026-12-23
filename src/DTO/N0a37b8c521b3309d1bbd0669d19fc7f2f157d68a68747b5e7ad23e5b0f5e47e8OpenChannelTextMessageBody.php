<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N0a37b8c521b3309d1bbd0669d19fc7f2f157d68a68747b5e7ad23e5b0f5e47e8OpenChannelMessageBodyType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N0a37b8c521b3309d1bbd0669d19fc7f2f157d68a68747b5e7ad23e5b0f5e47e8OpenChannelTextMessageBody extends DTO
{
    public N0a37b8c521b3309d1bbd0669d19fc7f2f157d68a68747b5e7ad23e5b0f5e47e8OpenChannelMessageBodyType $type;

    #[Length(min: 1, max: 4096)]
    public string $text;
}
