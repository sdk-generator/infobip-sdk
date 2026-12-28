<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Ccca\Resource1\AgentConfigs\ByAgentId\WrapUp;

use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Put extends QueryParams
{
    #[Format('int32'), Range(min: 0)]
    public int $wrapUpSeconds;
}
