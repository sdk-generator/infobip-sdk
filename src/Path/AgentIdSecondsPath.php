<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Request\UriParams;

final class AgentIdSecondsPath extends UriParams
{
    #[Required]
    public string $agentId;

    #[Required, Format('int32')]
    public int $seconds;
}
