<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Ccaas\Resource1\Agents\ByAgentId\Queues;

final class ByQueueId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'agentId',
        'queueId',
    ];

    public string $agentId;
    public string $queueId;

    public function __construct(string $agentId, string $queueId)
    {
        $this->agentId = $agentId;
        $this->queueId = $queueId;
        $this->validateLevel('request');
    }
}
