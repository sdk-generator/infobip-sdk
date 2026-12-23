<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class SwitchCase extends DTO
{
    #[Format('int32')]
    public int $actionId;

    #[Required]
    public CaseObject $case;

    #[Required]
    public string $switch;
}
