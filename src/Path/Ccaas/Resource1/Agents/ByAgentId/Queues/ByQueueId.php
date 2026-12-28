<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Ccaas\Resource1\Agents\ByAgentId\Queues;

use \SDKRuntime\Request\UriParams;

final class ByQueueId extends UriParams
{
    public string $agentId;

    public string $queueId;
}
