<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, NullableField};
use \SDKRuntime\Models\DTO;

final class AgentConfigWrapUpApiModel extends DTO
{
    #[Format('int32'), NullableField]
    public ?int $wrapUpSeconds;
}
