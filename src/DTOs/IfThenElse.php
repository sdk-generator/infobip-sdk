<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{IfThenElseElse, IfThenElseThen};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class IfThenElse extends DTO
{
    #[Format('int32')]
    public int $actionId;

    public IfThenElseElse $else;

    #[Required]
    public string $if;

    public IfThenElseThen $then;
}
