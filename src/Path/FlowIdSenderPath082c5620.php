<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class FlowIdSenderPath082c5620 extends UriParams
{
    #[Required, Length(min: 1)]
    public string $flowId;

    #[Required, Length(min: 1)]
    public string $sender;
}
