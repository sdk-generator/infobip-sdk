<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Subscriptions\Resource1\Subscription\ByChannel\Post;

use \InfobipSDK\Enums\Subscriptions\Resource1\Subscription\ByChannel\Post\SimpleBlocklistEvents;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FormatAwareBlocklistEvents extends DTO
{
    #[Required]
    public SimpleBlocklistEvents $event;

    #[Required]
    public string $format;
}
