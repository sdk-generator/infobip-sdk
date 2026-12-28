<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Ccaas\Voice\Resource2\Agent\ByAgentId\WrapUpTime\Add;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\UriParams;

final class BySeconds extends UriParams
{
    public string $agentId;

    #[Format('int32')]
    public int $seconds;
}
