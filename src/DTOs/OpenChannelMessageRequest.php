<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\OpenChannelMessageRequest\Metadata;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class OpenChannelMessageRequest extends DTO
{
    #[Required]
    public OpenChannelMessageContent $content;

    #[Required, Length(min: 1)]
    public string $destination;

    public Metadata $metadata;

    public OpenChannelWebhookData $responseWebhook;

    #[Required, Length(min: 0, max: 255)]
    public string $sender;
}
