<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \InfobipSDK\Enums\N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fSubscriptionChannel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class ChannelSubscriptionIdPathd5544173 extends UriParams
{
    #[Required]
    public N6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33fSubscriptionChannel $channel;

    #[Required]
    public string $subscriptionId;
}
