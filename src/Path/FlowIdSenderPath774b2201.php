<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class FlowIdSenderPath774b2201 extends UriParams
{
    #[Required]
    public string $flowId;

    #[Required, Length(min: 1)]
    public string $sender;
}
