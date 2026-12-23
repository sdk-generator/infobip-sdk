<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WhileDoDo;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WhileDo extends DTO
{
    #[Required]
    public WhileDoDo $do;

    #[Required]
    public string $while;
}
