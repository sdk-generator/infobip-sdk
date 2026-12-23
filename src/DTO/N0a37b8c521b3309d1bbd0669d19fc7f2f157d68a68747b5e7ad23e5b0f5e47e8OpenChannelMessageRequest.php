<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N0a37b8c521b3309d1bbd0669d19fc7f2f157d68a68747b5e7ad23e5b0f5e47e8OpenChannelMessageRequestMetadata;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N0a37b8c521b3309d1bbd0669d19fc7f2f157d68a68747b5e7ad23e5b0f5e47e8OpenChannelMessageRequest extends DTO
{
    #[Required]
    public N0a37b8c521b3309d1bbd0669d19fc7f2f157d68a68747b5e7ad23e5b0f5e47e8OpenChannelMessageContent $content;

    #[Required, Length(min: 1)]
    public string $destination;

    public N0a37b8c521b3309d1bbd0669d19fc7f2f157d68a68747b5e7ad23e5b0f5e47e8OpenChannelMessageRequestMetadata $metadata;

    public N0a37b8c521b3309d1bbd0669d19fc7f2f157d68a68747b5e7ad23e5b0f5e47e8OpenChannelWebhookData $responseWebhook;

    #[Required, Length(min: 0, max: 255)]
    public string $sender;
}
