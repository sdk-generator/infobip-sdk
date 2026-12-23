<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N0a37b8c521b3309d1bbd0669d19fc7f2f157d68a68747b5e7ad23e5b0f5e47e8WebhookRequest extends DTO
{
    public stdClass $callbackData;

    #[Required, Length(min: 0, max: 255)]
    public string $destination;

    #[Required]
    public N0a37b8c521b3309d1bbd0669d19fc7f2f157d68a68747b5e7ad23e5b0f5e47e8OpenChannelMessageContent $message;

    #[Required, Length(min: 1)]
    public string $sender;
}
