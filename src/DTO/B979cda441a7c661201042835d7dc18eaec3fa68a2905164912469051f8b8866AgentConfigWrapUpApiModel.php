<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, NullableField};
use \SDKRuntime\Models\DTO;

final class B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866AgentConfigWrapUpApiModel extends DTO
{
    #[Format('int32'), NullableField]
    public ?int $wrapUpSeconds;
}
