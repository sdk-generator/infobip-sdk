<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Ccaas\Voice\Resource2\AgentRecordingConfigs;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'agentIds' => 'agentIds',
        ],
    ];

    public ?string $agentIds;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $agentIds = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($agentIds !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->agentIds = $agentIds;
        }
        $this->validateLevel('request');
    }
}
