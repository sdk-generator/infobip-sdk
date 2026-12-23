<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class AgentIdQueueIdPath extends UriParams
{
    #[Required]
    public string $agentId;

    #[Required]
    public string $queueId;
}
