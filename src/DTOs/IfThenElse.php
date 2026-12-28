<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\IfThenElse\{ElseModel, Then};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class IfThenElse extends DTO
{
    #[Format('int32')]
    public int $actionId;

    public ElseModel $else;

    #[Required]
    public string $if;

    public Then $then;
}
