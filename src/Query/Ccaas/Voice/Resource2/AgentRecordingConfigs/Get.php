<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Ccaas\Voice\Resource2\AgentRecordingConfigs;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $agentIds;
}
