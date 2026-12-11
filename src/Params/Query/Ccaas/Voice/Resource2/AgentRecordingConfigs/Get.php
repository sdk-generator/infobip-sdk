<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Ccaas\Voice\Resource2\AgentRecordingConfigs;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?string $agentIds;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $agentIds = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($agentIds !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->agentIds = $agentIds;
        }
        $this->validateLevel('request');
    }
}
