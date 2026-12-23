<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \InfobipSDK\Enums\SubscriptionChannel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class ChannelPath extends UriParams
{
    #[Required]
    public SubscriptionChannel $channel;
}
