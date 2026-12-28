<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Subscriptions\Resource1\Subscription\ByChannel\Post;

use \InfobipSDK\Enums\Subscriptions\Resource1\Subscription\ByChannel\Post\SimpleAppleMessagesForBusinessEvents;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FormatAwareAppleMessagesForBusinessEvents extends DTO
{
    #[Required]
    public SimpleAppleMessagesForBusinessEvents $event;

    #[Required]
    public string $format;
}
