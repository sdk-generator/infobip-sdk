<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Whatsapp\Resource1\Senders\BySender\Flows\ByFlowId;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Deprecate extends UriParams
{
    #[Length(min: 1)]
    public string $flowId;

    #[Length(min: 1)]
    public string $sender;
}
