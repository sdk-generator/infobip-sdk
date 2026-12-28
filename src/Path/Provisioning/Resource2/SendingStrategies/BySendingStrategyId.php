<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Provisioning\Resource2\SendingStrategies;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class BySendingStrategyId extends UriParams
{
    #[Length(min: 1)]
    public string $sendingStrategyId;
}
