<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Subscriptions\Resource1\Subscription\ByChannel\Post;

use \InfobipSDK\Enums\SubscriptionsSimpleMmsEvents;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FormatAwareMmsEvents extends DTO
{
    #[Required]
    public SubscriptionsSimpleMmsEvents $event;

    #[Required]
    public string $format;
}
