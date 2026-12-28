<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WebhookRequest extends DTO
{
    public stdClass $callbackData;

    #[Required, Length(min: 0, max: 255)]
    public string $destination;

    #[Required]
    public OpenChannelMessageContent $message;

    #[Required, Length(min: 1)]
    public string $sender;
}
